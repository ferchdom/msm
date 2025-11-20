<?php

declare(strict_types=1);

namespace App\Infrastructure\Service\Dispensing\Strategy;

use App\Event\ProviderRequestEvent;
use App\Infrastructure\Service\Dispensing\DataTransfer\ProviderAuthToken;
use App\Infrastructure\Service\Dispensing\Strategy\Contract\Capability\AffiliateProviderInterface;
use App\Infrastructure\Service\Dispensing\Strategy\Contract\Capability\AuthenticationProviderInterface;
use App\Infrastructure\Service\Dispensing\Strategy\Contract\Capability\PrescriptionProviderInterface;
use App\Infrastructure\Service\Dispensing\Strategy\Contract\ProviderAdapterInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Uid\Uuid;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

readonly class CompensarAdapter implements
    ProviderAdapterInterface,
    AuthenticationProviderInterface,
    AffiliateProviderInterface,
    PrescriptionProviderInterface
{
    public function __construct(
        private HttpClientInterface      $client,
        private TagAwareCacheInterface   $cache,
        private Environment              $twig,
        private EventDispatcherInterface $dispatcher,
        private array                    $config
    )
    {
    }

    /**
     * @param array $criteria
     * @return array
     * @throws InvalidArgumentException
     * @throws TransportExceptionInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws DecodingExceptionInterface
     */
    public function getAffiliate(array $criteria): array
    {
        $token = $this->authenticate();

        $traceId = Uuid::v4()->toRfc4122();

        $data = [
            'sApl' => $this->config['sApl'],
            'IDAfiliado' => $criteria['documentNumber'],
            'TIDAfiliado' => $criteria['documentType'],
            'Opcion' => 1,
            'Formato' => 'json',
            'CodEPS' => $this->config['CodEPS'],
        ];

        $this->dispatcher->dispatch(
            new ProviderRequestEvent(
                static::class,
                __METHOD__,
                $data,
                $traceId
            ),
            ProviderRequestEvent::PROVIDER_REQUEST_STARTED
        );

        $response = $this->client->request('GET', $this->config['affiliate_url'], [
            'headers' => [
                'Authorization' => $token->__toString(),
                'SKey' => $this->config['SKey'],
                'UserName' => $this->config['UserName'],
                'UserPass' => $this->config['UserPass'],
            ],
            'query' => $data
        ]);

        if ($response->getStatusCode() !== 200) {
            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    __METHOD__,
                    $data,
                    $traceId,
                    $response->toArray(false),
                    $response->getStatusCode(),
                    $response->getContent(false)
                ),
                ProviderRequestEvent::PROVIDER_REQUEST_FAILED
            );
            throw new BadRequestHttpException($response->getContent(false));
        }

        $parsed = $response->toArray();

        if (isset($parsed['ConsultarAfiliadoOut']['Errores'])) {
            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    __METHOD__,
                    $data,
                    $traceId,
                    $response->toArray(false),
                    $response->getStatusCode(),
                    $response->getContent(false)
                ),
                ProviderRequestEvent::PROVIDER_REQUEST_FAILED
            );
            throw new BadRequestHttpException('The member you are trying to view is not registered.');
        }

        $this->dispatcher->dispatch(
            new ProviderRequestEvent(
                static::class,
                __METHOD__,
                $data,
                $traceId,
                $response->toArray(false),
                $response->getStatusCode()
            ),
            ProviderRequestEvent::PROVIDER_REQUEST_COMPLETED
        );

        return $parsed['ConsultarAfiliadoOut'];
    }

    /**
     * @return ProviderAuthToken
     * @throws InvalidArgumentException
     */
    public function authenticate(): ProviderAuthToken
    {
        $method = __METHOD__;

        return $this->cache->get(static::getProviderKey(), function (ItemInterface $item) use ($method) {
            $traceId = Uuid::v4()->toRfc4122();

            $data = [
                'grant_type' => $this->config['grant_type'],
                'client_id' => $this->config['client_id'],
                'client_secret' => $this->config['client_secret'],
                'scope' => $this->config['scope'],
            ];

            $this->dispatcher->dispatch(
                new ProviderRequestEvent(static::class, $method, $data, $traceId),
                ProviderRequestEvent::PROVIDER_AUTHENTICATION_STARTED
            );

            $response = $this->client->request('POST', $this->config['token_url'], [
                'headers' => ['Content-Type' => 'application/json'],
                'body' => json_encode($data)
            ]);

            if ($response->getStatusCode() !== 200) {
                $this->dispatcher->dispatch(
                    new ProviderRequestEvent(
                        static::class,
                        $method,
                        $data,
                        $traceId,
                        $response->toArray(false),
                        $response->getStatusCode(),
                        $response->getContent(false)
                    ),
                    ProviderRequestEvent::PROVIDER_AUTHENTICATION_FAILED
                );

                throw new BadRequestHttpException($response->getContent(false));
            }

            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    $method,
                    $data,
                    $traceId,
                    $response->toArray(false),
                    $response->getStatusCode()
                ),
                ProviderRequestEvent::PROVIDER_AUTHENTICATION_COMPLETED
            );

            $response = $response->toArray();

            $item->expiresAfter($response['expires_in']);

            return new ProviderAuthToken(
                $response['token_type'],
                $response['access_token']
            );
        });
    }

    /**
     * @return string
     */
    public static function getProviderKey(): string
    {
        return 'compensar';
    }

    /**
     * @param array $criteria
     * @return array
     * @throws ClientExceptionInterface
     * @throws InvalidArgumentException
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     * @throws DecodingExceptionInterface
     */
    public function getAuthorizedPrescriptions(array $criteria): array
    {
        $token = $this->authenticate();

        $traceId = Uuid::v4()->toRfc4122();

        $data = [
            'sApl' => $this->config['sApl'],
            'CodigoEps' => $this->config['CodEPS'],
            'NitPrestador' => $this->config['NitPrestador'],
            'Identificacion' => $criteria['documentNumber'],
            'TipoIdentificacion' => $criteria['documentType'],
            'Opcion' => 0,
            'Formato' => 'json',
        ];

        $this->dispatcher->dispatch(
            new ProviderRequestEvent(
                static::class,
                __METHOD__,
                $data,
                $traceId
            ),
            ProviderRequestEvent::PROVIDER_REQUEST_STARTED
        );

        $response = $this->client->request('GET', $this->config['prescription_url'], [
            'headers' => [
                'Authorization' => $token->__toString(),
                'SKey' => $this->config['SKey'],
                'UserName' => $this->config['UserName'],
                'UserPass' => $this->config['UserPass'],
            ],
            'query' => $data
        ]);

        if ($response->getStatusCode() !== 200) {
            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    __METHOD__,
                    $data,
                    $traceId,
                    $response->toArray(false),
                    $response->getStatusCode(),
                    $response->getContent(false)
                ),
                ProviderRequestEvent::PROVIDER_REQUEST_FAILED
            );
            throw new BadRequestHttpException($response->getContent(false));
        }

        $parsed = $response->toArray();

        if (
            !isset($parsed['ConsultaMedicamentosAutorizadosOut']['ConsultaMedicamentosAutorizados']) ||
            isset($parsed['ConsultaMedicamentosAutorizadosOut']['Errores'])
        ) {
            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    __METHOD__,
                    $data,
                    $traceId,
                    $response->toArray(false),
                    $response->getStatusCode(),
                    $response->getContent(false)
                ),
                ProviderRequestEvent::PROVIDER_REQUEST_FAILED
            );
            return [];
        }

        $this->dispatcher->dispatch(
            new ProviderRequestEvent(
                static::class,
                __METHOD__,
                $data,
                $traceId,
                $response->toArray(false),
                $response->getStatusCode()
            ),
            ProviderRequestEvent::PROVIDER_REQUEST_COMPLETED
        );

        return $parsed['ConsultaMedicamentosAutorizadosOut']['ConsultaMedicamentosAutorizados'];
    }

    /**
     * @param array $payload
     * @return void
     * @throws ClientExceptionInterface
     * @throws InvalidArgumentException
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     * @throws LoaderError
     * @throws RuntimeError
     * @throws SyntaxError
     */
    public function authorizePrescription(array $payload): void
    {
        $token = $this->authenticate();

        $traceId = Uuid::v4()->toRfc4122();

        $xml = $this->twig->render('soap/service.xml.twig', [
            'identification' => $this->config['NitPrestador'],
            'eps' => $this->config['CodEPS'],
            'pharmacy' => $this->config['PuntoAtencion'],
            'birth_date' => $payload['birthDate'],
            'affiliate_document_type' => $payload['documentType'],
            'affiliate_document_number' => $payload['documentNumber'],
            'diagnosis' => $payload['diagnosis'],
            'service' => $payload['service'],
            'phone' => $payload['phone'],
            'provider_id' => $payload['providerId'],
            'provider_type' => $payload['providerType'],
            'products' => $payload['products'],
        ]);

        $data = $this->twig->render('soap/authorize_medicine.xml.twig', [
            'application_code' => $this->config['sApl'],
            'xml' => $xml,
        ]);

        $this->dispatcher->dispatch(
            new ProviderRequestEvent(
                static::class,
                __METHOD__,
                (array)$data,
                $traceId
            ),
            ProviderRequestEvent::PROVIDER_REQUEST_STARTED
        );

        try {
            $response = $this->client->request('POST', $this->config['prescription_authorize_url'], [
                'headers' => [
                    'Authorization' => $token->__toString(),
                    'SKey' => $this->config['SKey'],
                    'UserName' => $this->config['UserName'],
                    'UserPass' => $this->config['UserPass'],
                    'Content-Type' => 'application/xml',
                ],
                'body' => $data
            ]);
        } catch (TransportExceptionInterface $e) {
            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    __METHOD__,
                    (array)$data,
                    $traceId,
                    null,
                    null,
                    $e->getMessage()
                ),
                ProviderRequestEvent::PROVIDER_REQUEST_FAILED
            );
        }

        if (!isset($response)) {
            return;
        }

        if ($response->getStatusCode() !== 200) {
            $this->dispatcher->dispatch(
                new ProviderRequestEvent(
                    static::class,
                    __METHOD__,
                    (array)$data,
                    $traceId,
                    [$response->getContent(false)],
                    $response->getStatusCode(),
                    $response->getContent(false)
                ),
                ProviderRequestEvent::PROVIDER_REQUEST_FAILED
            );
            throw new BadRequestHttpException($response->getContent(false));
        }

        $this->dispatcher->dispatch(
            new ProviderRequestEvent(
                static::class,
                __METHOD__,
                (array)$data,
                $traceId,
                [$response->getContent(false)],
                $response->getStatusCode()
            ),
            ProviderRequestEvent::PROVIDER_REQUEST_COMPLETED
        );
    }
}
