<?php

namespace App\Infrastructure\Service\Dispensing\Strategy\Contract\Capability;

interface AffiliateProviderInterface
{
    public function getAffiliate(array $criteria): array;
}
