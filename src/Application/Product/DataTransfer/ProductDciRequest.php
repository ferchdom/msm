<?php

namespace App\Application\Product\DataTransfer;

final readonly class ProductDciRequest
{
    public string $dci;

    public string $posology;

    public int $quantity;

    public function __construct(
        string $name,
        string $presentation,
        string $dosage,
        string $administrationFrequency,
        int    $quantity
    )
    {
        $this->dci = $name . ' ' . $presentation;
        $this->quantity = $quantity;
        $this->posology = $dosage . ' ' . $administrationFrequency;
    }
}
