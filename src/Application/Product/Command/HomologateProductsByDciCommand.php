<?php

namespace App\Application\Product\Command;

use App\Application\Product\DataTransfer\ProductDciRequest;
use App\Domain\Shared\ValueObject\ContractId;

final readonly class HomologateProductsByDciCommand
{

    /**
     * @param array<ProductDciRequest> $products
     * @param ContractId $contractId
     */
    public function __construct(
        public array $products,
        public ContractId $contractId
    ) {}
}
