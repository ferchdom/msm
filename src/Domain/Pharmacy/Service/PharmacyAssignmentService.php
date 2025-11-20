<?php

namespace App\Domain\Pharmacy\Service;

use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Pharmacy\Exception\PharmacyAssignmentException;
use App\Domain\Pharmacy\Policy\PharmacyAssignmentPolicyInterface;
use App\Domain\Pharmacy\ValueObject\PharmacyId;
use App\Domain\Shared\Enum\Eps;

final readonly class PharmacyAssignmentService implements PharmacyAssignmentServiceInterface
{
    /**
     * @param iterable<PharmacyAssignmentPolicyInterface> $policies
     */
    public function __construct(
        private iterable $policies
    ) { }

    public function assignPharmacyToAffiliate(Affiliate $affiliate): void
    {
        $pharmacyId = $this->findPharmacyForLocation($affiliate->getPharmacyLocation(), $affiliate->getEpsCode());

        if ($pharmacyId === null) {
            throw new PharmacyAssignmentException(
                sprintf(
                    'No se puede asignar farmacia para la ubicación %s en EPS %s',
                    $affiliate->getPharmacyLocation()->getName(),
                    $affiliate->getEpsCode()->value
                )
            );
        }

        $affiliate->assignPharmacy(PharmacyId::fromInt($pharmacyId));
    }

    private function findPharmacyForLocation(PharmacyLocation $location, Eps $epsCode): ?int
    {
        $policy = $this->findPolicy($epsCode);

        return $policy?->assignPharmacy($location);
    }

    private function findPolicy(Eps $epsCode): ?PharmacyAssignmentPolicyInterface
    {
        foreach ($this->policies as $policy) {
            if ($policy->supports($epsCode)) {
                return $policy;
            }
        }

        return null;
    }

    public function canAffiliateBeDispensed(Affiliate $affiliate, PharmacyLocation $location): bool
    {
        $policy = $this->findPolicy($affiliate->getEpsCode());

        if (!$policy) {
            return false;
        }

        return $policy->canBeDispensed($location);
    }
}
