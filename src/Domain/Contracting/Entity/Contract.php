<?php

namespace App\Domain\Contracting\Entity;

use App\Domain\Shared\Enum\Eps;
use App\Domain\Shared\ValueObject\ContractId;
use Ds\Set;

final readonly class Contract
{
    private ContractId $id;

    private Eps $eps;

    private \DateTimeImmutable $startDate;

    private \DateTimeImmutable $endDate;

    private bool $active;

    /**
     * @var Set<ContractedProduct>
     */
    private Set $products;

    public function __construct(
        ContractId $id,
        Eps $eps,
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDate,
        bool $active,
        Set $products
    ) {
        $this->id = $id;
        $this->eps = $eps;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->active = $active;
        $this->products = $products;
    }

    public function getId(): ContractId
    {
        return $this->id;
    }

    public function getEps(): Eps
    {
        return $this->eps;
    }

    public function getProducts(): Set
    {
        return $this->products;
    }

    public function isActive(): bool
    {
        $now = new \DateTimeImmutable();
        return $this->active && $this->startDate <= $now && $this->endDate >= $now;
    }
}
