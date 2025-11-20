<?php

namespace App\Application\Affiliate\Process;

use App\Application\Affiliate\UseCase\AffiliateDataManagementUseCase;
use App\Application\Affiliate\UseCase\SearchAffiliateDataEpsUseCase;
use App\Application\Affiliate\UseCase\ValidateAffiliateEligibilityUseCase;
use App\Domain\Affiliate\Criteria\AffiliateSearchCriteria;
use App\Domain\Affiliate\Entity\Affiliate;
use App\Domain\Affiliate\Exception\AffiliateNotFoundException;

final readonly class AffiliateManagementProcess
{
    public function __construct(
        private SearchAffiliateDataEpsUseCase $searchUseCase,
        private AffiliateDataManagementUseCase $managementUseCase,
        private ValidateAffiliateEligibilityUseCase $eligibilityUseCase
    ) { }

    /**
     * @param AffiliateSearchCriteria $criteria
     * @return Affiliate
     * @throws AffiliateNotFoundException
     */
    public function run(AffiliateSearchCriteria $criteria): Affiliate
    {
        $affiliate = $this->searchUseCase->execute($criteria);

        $affiliate = $this->managementUseCase->execute($affiliate);

        $this->eligibilityUseCase->execute($affiliate);

        return $affiliate;
    }
}
