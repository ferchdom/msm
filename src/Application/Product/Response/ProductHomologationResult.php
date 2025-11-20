<?php

namespace App\Application\Product\Response;

final readonly class ProductHomologationResult
{
    public function __construct(
        public   string $productId,
        public string $posology,
        public int $quantity,
    ) {}
}
