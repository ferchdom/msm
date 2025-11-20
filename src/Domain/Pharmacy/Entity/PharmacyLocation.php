<?php

namespace App\Domain\Pharmacy\Entity;

final class PharmacyLocation
{
    private string $code;

    private string $name;

    private string $location;

    public function __construct(
        string $code,
        string $name,
        string $location,
    ) {
        $this->code = $code;
        $this->name = $name;
        $this->location = $location;
    }

    public function equals(self $other): bool
    {
        return $this->code === $other->getCode();
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLocation(): string
    {
        return $this->location;
    }
}
