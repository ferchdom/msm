<?php

namespace App\Domain\Shared\Service;

interface AuthenticationGatewayInterface
{
    public function authenticate(): string;

    public function refreshToken(): string;

    public function isTokenValid(): bool;

    public function getToken(): ?string;
}
