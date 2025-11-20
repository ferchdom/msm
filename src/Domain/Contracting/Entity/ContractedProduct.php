<?php

namespace App\Domain\Contracting\Entity;

use App\Domain\Shared\ValueObject\ContractId;
use App\Domain\Shared\ValueObject\ProductId;

final class ContractedProduct
{
    private ProductId $productId;

    private ContractId $contractId;

    private string $name;

    private int $priority;

    private string $type;

    private bool $event;

    private bool $conditionedEvent;

    private bool $fractionable;

    private bool $promotionAndPrevention;

    private bool $dispensed;

    private bool $acute;

    private bool $chronic;

    private bool $administrativePending;

    public function __construct(
        ProductId $productId,
        ContractId $contractId,
        string $name,
        string $priority,
        string $type,
        bool $event,
        bool $conditionedEvent,
        bool $fractionable,
        bool $promotionAndPrevention,
        bool $dispensed,
        bool $acute = false,
        bool $chronic = false,
        bool $administrativePending = false,
    ) {
        $this->productId = $productId;
        $this->contractId = $contractId;
        $this->name = $name;
        $this->priority = $priority;
        $this->type = $type;
        $this->event = $event;
        $this->conditionedEvent = $conditionedEvent;
        $this->fractionable = $fractionable;
        $this->promotionAndPrevention = $promotionAndPrevention;
        $this->dispensed = $dispensed;
        $this->acute = $acute;
        $this->chronic = $chronic;
        $this->administrativePending = $administrativePending;
    }

    public function getProductId(): ProductId
    {
        return $this->productId;
    }

    public function getContractId(): ContractId
    {
        return $this->contractId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function isEvent(): bool
    {
        return $this->event;
    }

    public function isConditionedEvent(): bool
    {
        return $this->conditionedEvent;
    }

    public function isFractionable(): bool
    {
        return $this->fractionable;
    }

    public function isPromotionAndPrevention(): bool
    {
        return $this->promotionAndPrevention;
    }

    public function canBeDispensed(): bool
    {
        return $this->dispensed;
    }

    public function isAcute(): bool
    {
        return $this->acute;
    }

    public function isChronic(): bool
    {
        return $this->chronic;
    }

    public function isAdministrativePending(): bool
    {
        return $this->administrativePending;
    }
}
