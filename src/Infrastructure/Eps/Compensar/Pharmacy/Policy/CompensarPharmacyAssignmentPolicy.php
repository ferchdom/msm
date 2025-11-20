<?php

namespace App\Infrastructure\Eps\Compensar\Pharmacy\Policy;

use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Pharmacy\Policy\PharmacyAssignmentPolicyInterface;
use App\Domain\Shared\Enum\Eps;

class CompensarPharmacyAssignmentPolicy implements PharmacyAssignmentPolicyInterface
{
    private const array ALLOWED_LOCATION_CODES = [
        1007, 1024, 1052, 1057, 1066, 1067, 1134, 1192, 1131, 1115, 1132, 1107
    ];

    private const int PHARMACY_RED_CENTRO = 100078;

    private const int PHARMACY_DEFAULT = 100077;

    public function supports(Eps $epsCode): bool
    {
        return Eps::COMPENSAR === $epsCode;
    }

    public function assignPharmacy(PharmacyLocation $location): ?int
    {
        if (!$this->canBeDispensed($location)) {
            return null;
        }

        if (str_contains($location->getLocation(), 'RED CENTRO')) {
            return self::PHARMACY_RED_CENTRO;
        }

        return self::PHARMACY_DEFAULT;
    }

    public function canBeDispensed(PharmacyLocation $location): bool
    {
        return in_array((int)$location->getCode(), self::ALLOWED_LOCATION_CODES);
    }
}
