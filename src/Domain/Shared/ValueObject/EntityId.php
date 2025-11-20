<?php

declare(strict_types=1);

namespace App\Domain\Shared\ValueObject;

abstract class EntityId
{
    private function __construct(protected ?int $value)
    {
        if (!is_null($value) && $value <= 0) {
            throw new \InvalidArgumentException('ID must be positive');
        }
    }

    public static function none(): static
    {
        return new static(null);
    }

    public static function fromInt(int $value): static
    {
        return new static($value);
    }

    public static function fromString(string $value): static
    {
        if ($value === 'empty') {
            return static::none();
        }

        if (!is_numeric($value) || (int) $value <= 0) {
            throw new \InvalidArgumentException('Invalid ID value: must be a positive integer or "empty"');
        }

        return new static((int) $value);
    }

    public function isPresent(): bool
    {
        return !is_null($this->value);
    }

    public function toInt(): int
    {
        if (is_null($this->value)) {
            throw new \InvalidArgumentException('Cannot convert empty ID to integer');
        }

        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function hashCode(): string
    {
        return $this->isPresent() ? (string) $this->value : 'empty';
    }

    public function toString(): string
    {
        return $this->isPresent() ? (string) $this->value : 'empty';
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
