<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'grupoproductocontrato')]
class ContractProductGroup
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idgrupoproductocontrato', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'idcontrato', type: 'integer')]
    private int $contractId;

    #[ORM\Column(name: 'grupoprincipioactivo', type: 'string', length: 45)]
    private string $activeIngredientGroup;

    #[ORM\Column(name: 'idrelpresentacionunidad', type: 'integer', nullable: true)]
    private int $unitPresentationId;

    #[ORM\Column(name: 'tipogrupo', type: 'smallint')]
    private int $groupType;

    #[ORM\OneToMany(targetEntity: PivotContractedProduct::class, mappedBy: 'contractProductGroup')]
    private Collection $contractedProducts;

    public function __construct()
    {
        $this->contractedProducts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContractId(): int
    {
        return $this->contractId;
    }

    public function setContractId(int $contractId): ContractProductGroup
    {
        $this->contractId = $contractId;
        return $this;
    }

    public function getActiveIngredientGroup(): string
    {
        return $this->activeIngredientGroup;
    }

    public function setActiveIngredientGroup(string $activeIngredientGroup): ContractProductGroup
    {
        $this->activeIngredientGroup = $activeIngredientGroup;
        return $this;
    }

    public function getUnitPresentationId(): int
    {
        return $this->unitPresentationId;
    }

    public function setUnitPresentationId(int $unitPresentationId): ContractProductGroup
    {
        $this->unitPresentationId = $unitPresentationId;
        return $this;
    }

    public function getGroupType(): int
    {
        return $this->groupType;
    }

    public function setGroupType(int $groupType): ContractProductGroup
    {
        $this->groupType = $groupType;
        return $this;
    }

    public function getContractedProducts(): Collection
    {
        return $this->contractedProducts;
    }

    public function setContractedProducts(Collection $contractedProducts): ContractProductGroup
    {
        $this->contractedProducts = $contractedProducts;
        return $this;
    }
}
