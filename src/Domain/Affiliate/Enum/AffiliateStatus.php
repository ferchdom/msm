<?php

namespace App\Domain\Affiliate\Enum;

enum AffiliateStatus : string
{
    case INITIAL = 'initial';

    case SEARCH_COMPLETED = 'search_completed';

    case DATA_MANAGED = 'data_managed';

    case VALIDATION_COMPLETED = 'validation_completed';

    case PROCESS_COMPLETED = 'process_completed';

    case VALIDATION_FAILED = 'validation_failed';

    case ELIGIBILITY_FAILED = 'eligibility_failed';
}
