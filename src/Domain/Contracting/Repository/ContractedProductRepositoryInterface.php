<?php

namespace App\Domain\Contracting\Repository;

use App\Domain\Shared\ValueObject\ContractId;

interface ContractedProductRepositoryInterface
{
    public function getAllContractedProducts(ContractId $contractId): array;
}
