<?php

namespace App\Infrastructure\Eps\Compensar\Authorization\Request;

use App\Domain\Authorization\Service\CreateAuthorizationRequestInterface;
use App\Domain\Shared\Enum\Eps;
use Ds\Map;

class CompensarAuthorizationRequest implements CreateAuthorizationRequestInterface
{
    private Map $data;

    public function __construct(array $data) {
        $this->data = new Map();
        foreach ($data as $key => $value) {
            $this->data->put($key, $value);
        }
    }

    public function data(): Map
    {
        return $this->data;
    }

    public function supports(Eps $eps): bool
    {
        return Eps::COMPENSAR === $eps;
    }
}
