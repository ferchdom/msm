<?php

namespace App\Application\Affiliate\UseCase;

use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Pharmacy\Service\PharmacyAssignmentService;

final readonly class ValidateAffiliateEligibilityUseCase
{
    public function __construct(
        private PharmacyAssignmentService $service
    ) { }

    public function execute(Affiliate $affiliate): void
    {
        $this->service->assignPharmacyToAffiliate($affiliate);
    }
}
