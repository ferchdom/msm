<?php

namespace App\Domain\Affiliate\Service;

use App\Domain\Affiliate\Criteria\AffiliateSearchCriteria;
use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Affiliate\Exception\AffiliateNotFoundException;
use App\Domain\Shared\Enum\Eps;

interface AffiliateQueryInterface
{
    /**
     * @param AffiliateSearchCriteria $criteria
     * @return Affiliate
     *
     * @throws AffiliateNotFoundException
     */
    public function search(AffiliateSearchCriteria $criteria): Affiliate;

    /**
     * @param Eps $eps
     * @return bool
     */
    public function supports(Eps $eps): bool;
}
