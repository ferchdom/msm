<?php

namespace App\Domain\Affiliate\Criteria;

use App\Domain\Shared\Enum\Eps;
use Ds\Map;

final class AffiliateSearchCriteria
{
    private Map $parameters;

    public function __construct(string $epsCode)
    {
        $this->parameters = new Map();
        $this->parameters->put('epsCode', Eps::tryFrom($epsCode));
    }

    public function addFilter(string $key, $value): self
    {
        $this->parameters->put($key, $value);
        return $this;
    }

    public function getEpsCode(): Eps
    {
        return $this->parameters->get('epsCode');
    }

    public function get(string $key, $default = null)
    {
        return $this->parameters->get($key, $default);
    }

    public function toArray(): array
    {
        return $this->parameters->toArray();
    }
}
