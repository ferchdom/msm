<?php

namespace App\Event;

readonly class PrescriptionCreatedEvent
{
    public function __construct(
        private int $prescriptionId,
        private string $type,
        private array  $data
    ) {}

    public function getType(): string
    {
        return $this->type;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getPrescriptionId(): int
    {
        return $this->prescriptionId;
    }
}
