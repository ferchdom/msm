<?php

namespace App\Infrastructure\Service\Dispensing\Strategy\Contract;

interface ProviderAdapterInterface
{
    public static function getProviderKey(): string;
}
