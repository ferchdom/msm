<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'producto')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idproducto', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'idtipodeproducto', type: 'integer')]
    private int $productType;

    #[ORM\OneToMany(targetEntity: PivotPresentationMedicine::class, mappedBy: 'product')]
    private ?PivotPresentationMedicine $pivotPresentationMedicine = null;

    #[ORM\OneToMany(targetEntity: PivotPresentationMedicine::class, mappedBy: 'product')]
    private ?PivotPresentationMedicalSupply $pivotPresentationMedicalSupply = null;

    #[ORM\Column(name: 'enviomodular', type: 'boolean', options: ['default' => false])]
    private bool $sendModular = false;

    #[ORM\Column(name: 'rotacionempaque', type: 'boolean', options: ['default' => false])]
    private bool $rotatePackaging = false;

    #[ORM\OneToOne(targetEntity: PivotContractedProduct::class, mappedBy: 'product')]
    private PivotContractedProduct $contractedProduct;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProductType(): int
    {
        return $this->productType;
    }

    public function setProductType(int $productType): Product
    {
        $this->productType = $productType;
        return $this;
    }

    public function isSendModular(): bool
    {
        return $this->sendModular;
    }

    public function setSendModular(bool $sendModular): Product
    {
        $this->sendModular = $sendModular;
        return $this;
    }

    public function isRotatePackaging(): bool
    {
        return $this->rotatePackaging;
    }

    public function setRotatePackaging(bool $rotatePackaging): Product
    {
        $this->rotatePackaging = $rotatePackaging;
        return $this;
    }

    public function getContractedProduct(): PivotContractedProduct
    {
        return $this->contractedProduct;
    }

    public function setContractedProduct(PivotContractedProduct $contractedProduct): Product
    {
        $this->contractedProduct = $contractedProduct;
        return $this;
    }

    public function getPivotPresentationMedicine(): ?PivotPresentationMedicine
    {
        return $this->pivotPresentationMedicine;
    }

    public function setPivotPresentationMedicine(?PivotPresentationMedicine $pivotPresentationMedicine): Product
    {
        $this->pivotPresentationMedicine = $pivotPresentationMedicine;
        return $this;
    }

    public function getPivotPresentationMedicalSupply(): ?PivotPresentationMedicalSupply
    {
        return $this->pivotPresentationMedicalSupply;
    }

    public function setPivotPresentationMedicalSupply(?PivotPresentationMedicalSupply $pivotPresentationMedicalSupply): Product
    {
        $this->pivotPresentationMedicalSupply = $pivotPresentationMedicalSupply;
        return $this;
    }
}
