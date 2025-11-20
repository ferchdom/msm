<?php

namespace App\Application\Affiliate\UseCase;

use App\Domain\Affiliate\Criteria\AffiliateSearchCriteria;
use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Affiliate\Exception\AffiliateNotFoundException;
use App\Infrastructure\Eps\AffiliateQueryRegistry;

final readonly class SearchAffiliateDataEpsUseCase
{
    public function __construct(
        private AffiliateQueryRegistry $registry
    ) { }

    /**
     * @param AffiliateSearchCriteria $criteria
     * @return Affiliate
     * @throws AffiliateNotFoundException
     */
    public function execute(AffiliateSearchCriteria $criteria): Affiliate
    {
        $query = $this->registry->get($criteria->getEpsCode());
        return $query->search($criteria);
    }
}
