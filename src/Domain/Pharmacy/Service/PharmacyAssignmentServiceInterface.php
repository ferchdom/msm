<?php

namespace App\Domain\Pharmacy\Service;

use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Shared\Enum\Eps;

interface PharmacyAssignmentServiceInterface
{
    public function assignPharmacyToAffiliate(Affiliate $affiliate): void;

    public function canAffiliateBeDispensed(Affiliate $affiliate, PharmacyLocation $location): bool;
}
