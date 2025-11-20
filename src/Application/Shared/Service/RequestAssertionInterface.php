<?php

namespace App\Application\Shared\Service;

interface RequestAssertionInterface
{
    public function validate(object $request): self;

    public function throw(): void;
}
