<?php

namespace App\Infrastructure\Eps\Compensar\Shared\Auth;

use DateTimeImmutable;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

final class CompensarTokenStorage
{
    private const string TOKEN_KEY = 'compensar_token_authentication';

    public function __construct(
        private readonly CacheItemPoolInterface $cache
    ) { }

    /**
     * @param string $token
     * @param DateTimeImmutable $expiresIn
     * @return void
     * @throws InvalidArgumentException
     */
    public function save(string $token, DateTimeImmutable $expiresIn): void
    {
        $item = $this->cache->getItem(self::TOKEN_KEY);
        $item->set($token);
        $item->expiresAt($expiresIn);
        $this->cache->save($item);
    }

    /**
     * @return ?string
     * @throws InvalidArgumentException
     */
    public function get(): ?string
    {
        $item = $this->cache->getItem(self::TOKEN_KEY);

        if (!$item->isHit()) {
            return null;
        }

        return $item->get();
    }

    /**
     * @return bool
     * @throws InvalidArgumentException
     */
    public function hasValidToken(): bool
    {
        return $this->cache->hasItem(self::TOKEN_KEY);
    }

    /**
     * @return void
     * @throws InvalidArgumentException
     */
    public function clear(): void
    {
        $this->cache->deleteItem(self::TOKEN_KEY);
    }
}
