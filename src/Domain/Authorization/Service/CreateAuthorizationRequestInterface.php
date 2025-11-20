<?php

namespace App\Domain\Authorization\Service;

use App\Domain\Shared\Enum\Eps;
use Ds\Map;

interface CreateAuthorizationRequestInterface
{
    public function data(): Map;

    public function supports(Eps $eps): bool;
}
