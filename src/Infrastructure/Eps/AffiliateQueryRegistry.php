<?php

namespace App\Infrastructure\Eps;

use App\Domain\Affiliate\Service\AffiliateQueryInterface;
use App\Domain\Shared\Enum\Eps;
use Ds\Set;
use RuntimeException;

class AffiliateQueryRegistry
{
    /** @var Set<AffiliateQueryInterface> */
    private Set $queries;

    public function __construct(iterable $queries)
    {
        $this->queries = new Set();
        foreach ($queries as $query) {
            if ($query instanceof AffiliateQueryInterface) {
                $this->queries->add($query);
            }
        }
    }

    public function get(Eps $eps): AffiliateQueryInterface
    {
        return $this->queries->filter(fn(AffiliateQueryInterface $query) => $query->supports($eps))->first()
            ?? throw new RuntimeException('No query found for eps ' . $eps->value);
    }
}
