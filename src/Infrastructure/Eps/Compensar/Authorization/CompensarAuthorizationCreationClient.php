<?php

namespace App\Infrastructure\Eps\Compensar\Authorization;

use App\Domain\Authorization\Service\AuthorizationCreationInterface;
use App\Domain\Authorization\Service\CreateAuthorizationRequestInterface;
use App\Domain\Shared\Enum\Eps;
use App\Domain\Shared\Exception\IntegrationWebServiceException;
use App\Infrastructure\Eps\Compensar\Authorization\Request\Builder\CompensarAuthorizationRequestBuilder;
use App\Infrastructure\Eps\Compensar\Authorization\Request\CompensarAuthorizationRequest;
use App\Infrastructure\Eps\Compensar\Authorization\Request\Formatter\CompensarXmlRequestFormatter;
use App\Infrastructure\Eps\Compensar\Shared\Auth\CompensarAuthenticator;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Throwable;

final readonly class CompensarAuthorizationCreationClient implements AuthorizationCreationInterface
{
    public function __construct(
        private CompensarXmlRequestFormatter $formatter,
        private CompensarAuthenticator       $authenticator,
        private HttpClientInterface          $client,
        private array                        $config,
    ) { }

    /**
     * @param CompensarAuthorizationRequest $request
     * @return void
     *
     * @throws IntegrationWebServiceException
     * @throws BadRequestHttpException
     */
    public function authorize(CreateAuthorizationRequestInterface $request): void
    {
        try {
            $response = $this->client->request('POST', $this->config['prescription_authorize_url'], [
                'headers' => [
                    'Authorization' => $this->authenticator->authenticate(),
                    'SKey' => $this->config['SKey'],
                    'UserName' => $this->config['UserName'],
                    'UserPass' => $this->config['UserPass'],
                    'Content-Type' => 'application/xml',
                ],
                'body' => $this->formatter->format(
                    CompensarAuthorizationRequestBuilder::build($request, $this->config)
                )
            ]);

            if ($response->getStatusCode() !== 200) {
                throw new BadRequestHttpException($response->getContent(false));
            }

            dd($response->getContent());

        } catch (Throwable $throwable) {
            # 'Ha ocurrido un error en la comunicación con el servicio de Compensar.'
            throw new IntegrationWebServiceException($throwable->getMessage());
        }
    }

    public function supports(Eps $eps): bool
    {
        return Eps::COMPENSAR === $eps;
    }
}
