<?php

namespace App\Domain\Pharmacy\Policy;

use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Shared\Enum\Eps;

interface PharmacyAssignmentPolicyInterface
{
    public function supports(Eps $epsCode): bool;

    public function assignPharmacy(PharmacyLocation $location): ?int;

    public function canBeDispensed(PharmacyLocation $location): bool;
}
