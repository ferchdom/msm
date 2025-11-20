<?php

namespace App\Application\Affiliate\UseCase;

use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Affiliate\Repository\AffiliateRepositoryInterface;

final readonly class AffiliateDataManagementUseCase
{
    public function __construct(
        private AffiliateRepositoryInterface $repository
    ) { }

    public function execute(Affiliate $affiliate): Affiliate
    {
        if (!$affiliate->getId()->isPresent()) {
            $this->repository->create($affiliate);
        } else {
            $this->repository->update($affiliate);
        }

        return $affiliate;
    }
}
