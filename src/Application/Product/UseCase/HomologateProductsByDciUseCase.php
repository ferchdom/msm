<?php

namespace App\Application\Product\UseCase;

use App\Application\Product\Command\HomologateProductsByDciCommand;
use App\Application\Product\DataTransfer\ProductDciRequest;
use App\Application\Product\Exception\NonProductContractedProductsException;
use App\Application\Product\Response\ProductHomologationResult;
use App\Application\Product\Service\EnhancedProductHomologation;
use App\Domain\Contracting\Repository\ContractedProductRepositoryInterface;

final readonly class HomologateProductsByDciUseCase
{
    public function __construct(
        private EnhancedProductHomologation           $metaphone,
        private ContractedProductRepositoryInterface $repository
    ) { }

    /**
     * @param HomologateProductsByDciCommand $command
     * @return array
     */
    public function execute(HomologateProductsByDciCommand $command): array
    {
        $contractedProducts = $this->repository->getAllContractedProducts($command->contractId);

        if (empty($contractedProducts)) {
            throw new NonProductContractedProductsException('No existen productos contratados para la EPS');
        }

        return array_filter(
            array_map(
                fn(ProductDciRequest $product) => $this->homologate(
                    $product, array_column($contractedProducts, 'description', 'id')
                ),
                $command->products
            )
        );
    }

    private function homologate(ProductDciRequest $product, array $contractedProducts): ?ProductHomologationResult
    {
        $result = $this->metaphone->match($product->dci, $contractedProducts);

        $bestMatch = $this->findBestMatch($result);

        if (is_null($bestMatch)) {
            return null;
        }

        return new ProductHomologationResult(
            productId: $bestMatch['id'],
            posology: $product->posology,
            quantity: $product->quantity,
        );
    }

    private function findBestMatch(array $result)
    {
        if (empty($result)) {
            return null;
        }

        $bestMatch = $result[0];

        foreach ($result as $item) {
            if ($item['similarity'] > $bestMatch['similarity']) {
                $bestMatch = $item;
            }
        }

        return $bestMatch;
    }
}
