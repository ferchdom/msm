<?php

namespace App\Infrastructure\Service\Dispensing\DataTransfer;

final readonly class ProviderAuthToken
{
    public function __construct(
        public string $type,
        public string $token
    ) { }

    public function __toString(): string
    {
        return sprintf('%s %s', $this->type, $this->token);
    }
}
