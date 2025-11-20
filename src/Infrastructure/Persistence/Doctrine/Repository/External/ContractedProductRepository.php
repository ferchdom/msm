<?php

namespace App\Infrastructure\Persistence\Doctrine\Repository\External;

use App\Domain\Contracting\Repository\ContractedProductRepositoryInterface;
use App\Domain\Shared\ValueObject\ContractId;
use App\Infrastructure\Persistence\Doctrine\Entity\External\PivotContractedProduct;
use App\Infrastructure\Persistence\Doctrine\Entity\External\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\ParameterType;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

class ContractedProductRepository extends ServiceEntityRepository implements ContractedProductRepositoryInterface
{
    private EntityManagerInterface $_em;

    public function __construct(ManagerRegistry $registry)
    {
        $this->_em = $registry->getManager('mesmeric');
        parent::__construct($registry, PivotContractedProduct::class);
    }

    public function getAllContractedProducts(ContractId $contractId): array
    {
        return $this->_em->createQueryBuilder()
            ->select('p.id', 'COALESCE(ppm.description, pms.description) AS description')
            ->from(Product::class, 'p')
            ->join('p.contractedProduct', 'cp')
            ->join('cp.contractProductGroup', 'cpg')
            ->leftJoin('p.pivotPresentationMedicine', 'ppm')
            ->leftJoin('p.pivotPresentationMedicalSupply', 'pms')
            ->where('cpg.contractId = :contractId')
            ->setParameter('contractId', $contractId->toInt(), ParameterType::INTEGER)
            ->getQuery()
            ->enableResultCache(3600, 'contracted_products_' . $contractId->toInt())
            ->getArrayResult();
    }
}
