<?php

namespace App\Infrastructure\Service\Dispensing\Strategy\Contract\Capability;

use App\Infrastructure\Service\Dispensing\DataTransfer\ProviderAuthToken;

interface AuthenticationProviderInterface
{
    public function authenticate(): ProviderAuthToken;
}
