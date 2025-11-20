<?php

namespace App\Domain\Affiliate\Repository;

use App\Domain\Affiliate\Entity\Affiliate;

interface AffiliateRepositoryInterface
{
    public function create(Affiliate $domain): Affiliate;

    public function update(Affiliate $domain): Affiliate;
}
