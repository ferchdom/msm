<?php

namespace App\Application\Authorization\UseCase;

use App\Application\Product\Response\ProductHomologationResult;
use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Shared\Enum\Eps;
use App\Infrastructure\Eps\AuthorizationCreationRegistry;
use App\Infrastructure\Eps\Compensar\Authorization\Request\CompensarAuthorizationRequest;

final readonly class CreateAuthorizationUseCase
{
    public function __construct(
        private AuthorizationCreationRegistry $registry
    ) { }

    /**
     * @param Affiliate $afiliate
     * @param ProductHomologationResult[] $products
     * @return void
     */
    public function execute(Affiliate $afiliate, array $products): void
    {
        $registry = $this->registry->get($afiliate->getEpsCode());
        $registry->authorize(
            new CompensarAuthorizationRequest([
                'birthDate' => $afiliate->getBirthDate()->format('Ymd'),
                'documentType' => $afiliate->getIdentificationDocument()->getType()->value,
                'documentNumber' => $afiliate->getIdentificationDocument()->getNumber(),
                'diagnosis' => 'E109',
                'service' => 'MEDICPOS',
                'phone' => $afiliate->getPhone(),
                'providerId' => '1129532339',
                'providerType' => 1,
                'products' => $products
            ])
        );
    }
}
