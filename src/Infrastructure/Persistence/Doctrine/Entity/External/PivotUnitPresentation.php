<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'relpresentacionunidad')]
class PivotUnitPresentation
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idrelpresentacionunidad', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'cantidadcontenido', type: 'integer')]
    private int $amount;

    #[ORM\Column(name: 'concentracion', type: 'float')]
    private float $strength;

    #[ORM\OneToMany(targetEntity: PivotPresentationMedicalSupply::class, mappedBy: 'pivotUnitPresentation')]
    private Collection $pivotPresentationMedicalSupplies;

    #[ORM\OneToMany(targetEntity: PivotPresentationMedicalSupply::class, mappedBy: 'pivotUnitPresentation')]
    private Collection $pivotPresentationMedicine;

    public function __construct()
    {
        $this->pivotPresentationMedicine = new ArrayCollection();
        $this->pivotPresentationMedicalSupplies = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function setAmount(int $amount): PivotUnitPresentation
    {
        $this->amount = $amount;
        return $this;
    }

    public function getStrength(): float
    {
        return $this->strength;
    }

    public function setStrength(float $strength): PivotUnitPresentation
    {
        $this->strength = $strength;
        return $this;
    }

    public function getPivotPresentationMedicalSupplies(): Collection
    {
        return $this->pivotPresentationMedicalSupplies;
    }

    public function setPivotPresentationMedicalSupplies(Collection $pivotPresentationMedicalSupplies): PivotUnitPresentation
    {
        $this->pivotPresentationMedicalSupplies = $pivotPresentationMedicalSupplies;
        return $this;
    }

    public function getPivotPresentationMedicine(): Collection
    {
        return $this->pivotPresentationMedicine;
    }

    public function setPivotPresentationMedicine(Collection $pivotPresentationMedicine): PivotUnitPresentation
    {
        $this->pivotPresentationMedicine = $pivotPresentationMedicine;
        return $this;
    }
}
