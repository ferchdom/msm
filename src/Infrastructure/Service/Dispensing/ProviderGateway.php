<?php

namespace App\Infrastructure\Service\Dispensing;

use RuntimeException;
use Symfony\Component\DependencyInjection\ServiceLocator;

final readonly class ProviderGateway
{
    public function __construct(
        private ServiceLocator $locator,
    ) { }

    public function resolve(string $alias): object
    {
        if (!$this->locator->has($alias)) {
            throw new RuntimeException(sprintf('Provider "%s" not found.', $alias));
        }

        $service = $this->locator->get($alias);

        if (!is_object($service)) {
            throw new RuntimeException(sprintf('Provider "%s" is not a object', $alias));
        }

        return $service;
    }
}
