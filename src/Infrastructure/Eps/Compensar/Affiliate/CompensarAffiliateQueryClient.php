<?php

namespace App\Infrastructure\Eps\Compensar\Affiliate;

use App\Domain\Affiliate\Criteria\AffiliateSearchCriteria;
use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Affiliate\Exception\AffiliateNotFoundException;
use App\Domain\Affiliate\Service\AffiliateQueryInterface;
use App\Domain\Shared\Enum\Eps;
use App\Domain\Shared\ValueObject\DocumentType;
use App\Infrastructure\Eps\Compensar\Affiliate\Adapter\CompensarAffiliateAdapter;
use App\Infrastructure\Eps\Compensar\Shared\Auth\CompensarAuthenticator;
use DateMalformedStringException;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class CompensarAffiliateQueryClient implements AffiliateQueryInterface
{
    public function __construct(
        protected HttpClientInterface       $client,
        protected CompensarAuthenticator    $authenticator,
        protected CompensarAffiliateAdapter $adapter,
        protected array                     $config,
    ) { }

    /**
     * @param AffiliateSearchCriteria $criteria
     * @return Affiliate
     * @throws InvalidArgumentException
     * @throws TransportExceptionInterface
     * @throws DateMalformedStringException
     * @throws ClientExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws AffiliateNotFoundException
     */
    public function search(AffiliateSearchCriteria $criteria): Affiliate
    {
        $documentType = DocumentType::fromExternal($criteria->get('documentType'), $criteria->getEpsCode());

        $response = $this->client->request('GET', $this->config['affiliate_url'], [
            'headers' => [
                'Authorization' => $this->authenticator->authenticate(),
                'SKey' => $this->config['SKey'],
                'UserName' => $this->config['UserName'],
                'UserPass' => $this->config['UserPass'],
            ],
            'query' => [
                'sApl' => $this->config['sApl'],
                'CodEPS' => $this->config['CodEPS'],
                'IDAfiliado' => $criteria->get('documentNumber'),
                'TIDAfiliado' => $documentType->value,
                'Opcion' => 1,
                'Formato' => 'json',
            ]
        ]);

        if ($response->getStatusCode() !== 200) {
            throw new BadRequestHttpException($response->getContent(false));
        }

        ['ConsultarAfiliadoOut' => $result] = $response->toArray(false);

        if (isset($result['Errores'])) {
            throw new AffiliateNotFoundException('El afiliado que está intentando buscar no está registrado.');
        }

        return $this->adapter->toDomain($result, $criteria->getEpsCode());
    }

    public function supports(Eps $eps): bool
    {
        return Eps::COMPENSAR === $eps;
    }
}
