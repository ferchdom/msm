<?php

namespace App\Infrastructure\Eps;

use App\Domain\Authorization\Service\AuthorizationCreationInterface;
use App\Domain\Shared\Enum\Eps;
use Ds\Set;
use RuntimeException;

class AuthorizationCreationRegistry
{
    /** @var Set<AuthorizationCreationInterface> */
    private Set $queries;

    public function __construct(iterable $queries)
    {
        $this->queries = new Set();
        foreach ($queries as $query) {
            if ($query instanceof AuthorizationCreationInterface) {
                $this->queries->add($query);
            }
        }
    }

    public function get(Eps $eps): AuthorizationCreationInterface
    {
        return $this->queries->filter(fn(AuthorizationCreationInterface $query) => $query->supports($eps))->first()
            ?? throw new RuntimeException('No query found for eps ' . $eps->value);
    }
}
