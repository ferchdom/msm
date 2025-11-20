<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use App\Domain\Contracting\Repository\ContractedProductRepositoryInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContractedProductRepositoryInterface::class)]
#[ORM\Table(name: 'relgrupoproducto')]
class PivotContractedProduct
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idrelgrupoproducto', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'prioridad', type: 'integer', options: ['default' => 1])]
    private int $priority;

    #[ORM\OneToOne(targetEntity: Product::class, inversedBy: 'contractedProduct')]
    #[ORM\JoinColumn(name: 'idproducto', referencedColumnName: 'idproducto')]
    private Product $product;

    #[ORM\ManyToOne(targetEntity: ContractProductGroup::class, inversedBy: 'contractedProducts')]
    #[ORM\JoinColumn(name: 'idgrupoproductocontrato', referencedColumnName: 'idgrupoproductocontrato')]
    private ContractProductGroup $contractProductGroup;

    #[ORM\Column(name: 'evento', type: 'boolean', options: ['default' => false])]
    private bool $event;

    #[ORM\Column(name: 'fraccionable', type: 'boolean', options: ['default' => false])]
    private bool $fractionable;

    #[ORM\Column(name: 'pyp', type: 'boolean', options: ['default' => false])]
    private bool $promotionAndPrevention;

    #[ORM\Column(name: 'dispensar', type: 'boolean', options: ['default' => false])]
    private bool $dispensed;

    #[ORM\Column(name: 'cronico', type: 'boolean', options: ['default' => false])]
    private bool $chronic;

    #[ORM\Column(name: 'agudo', type: 'boolean', options: ['default' => false])]
    private bool $acute;

    #[ORM\Column(name: 'pendienteadministrativo', type: 'boolean', options: ['default' => false])]
    private bool $administrativePending;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function setPriority(int $priority): PivotContractedProduct
    {
        $this->priority = $priority;
        return $this;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): PivotContractedProduct
    {
        $this->product = $product;
        return $this;
    }

    public function isEvent(): bool
    {
        return $this->event;
    }

    public function setEvent(bool $event): PivotContractedProduct
    {
        $this->event = $event;
        return $this;
    }

    public function isFractionable(): bool
    {
        return $this->fractionable;
    }

    public function setFractionable(bool $fractionable): PivotContractedProduct
    {
        $this->fractionable = $fractionable;
        return $this;
    }

    public function isPromotionAndPrevention(): bool
    {
        return $this->promotionAndPrevention;
    }

    public function setPromotionAndPrevention(bool $promotionAndPrevention): PivotContractedProduct
    {
        $this->promotionAndPrevention = $promotionAndPrevention;
        return $this;
    }

    public function canBeDispensed(): bool
    {
        return $this->dispensed;
    }

    public function setDispensed(bool $dispensed): PivotContractedProduct
    {
        $this->dispensed = $dispensed;
        return $this;
    }

    public function isChronic(): bool
    {
        return $this->chronic;
    }

    public function setChronic(bool $chronic): PivotContractedProduct
    {
        $this->chronic = $chronic;
        return $this;
    }

    public function isAcute(): bool
    {
        return $this->acute;
    }

    public function setAcute(bool $acute): PivotContractedProduct
    {
        $this->acute = $acute;
        return $this;
    }

    public function isAdministrativePending(): bool
    {
        return $this->administrativePending;
    }

    public function setAdministrativePending(bool $administrativePending): PivotContractedProduct
    {
        $this->administrativePending = $administrativePending;
        return $this;
    }

    public function getContractProductGroup(): ContractProductGroup
    {
        return $this->contractProductGroup;
    }

    public function setContractProductGroup(ContractProductGroup $contractProductGroup): PivotContractedProduct
    {
        $this->contractProductGroup = $contractProductGroup;
        return $this;
    }
}
