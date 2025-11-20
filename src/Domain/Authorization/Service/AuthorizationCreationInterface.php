<?php

namespace App\Domain\Authorization\Service;

use App\Domain\Shared\Enum\Eps;

interface AuthorizationCreationInterface
{
    public function authorize(CreateAuthorizationRequestInterface $request);

    public function supports(Eps $eps): bool;
}
