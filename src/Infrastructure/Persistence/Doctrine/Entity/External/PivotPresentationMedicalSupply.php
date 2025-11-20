<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'relinsumopresentacion')]
class PivotPresentationMedicalSupply
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idrelinsumopresentacion', type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: PivotUnitPresentation::class, inversedBy: 'pivotPresentationMedicalSupplies')]
    #[ORM\JoinColumn(name: 'idrelpresentacionunidad', referencedColumnName: 'idrelpresentacionunidad')]
    private PivotUnitPresentation $pivotUnitPresentation;

    #[ORM\ManyToOne(targetEntity: MedicalSupply::class, inversedBy: 'pivotPresentationMedicalSupply')]
    #[ORM\JoinColumn(name: 'idinsumo', referencedColumnName: 'idinsumo')]
    private MedicalSupply $medicalSupply;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'pivotPresentationMedicalSupply')]
    #[ORM\JoinColumn(name: 'idrelinsumopresentacion', referencedColumnName: 'idrelinsumopresentacion')]
    private Product $product;

    #[ORM\Column(name: 'descripcion', type: 'string', length: 255)]
    private string $description;

    #[ORM\Column(name: 'fraccionable', type: 'boolean', options: ['default' => false])]
    private bool $fractionable = false;

    #[ORM\Column(name: 'cliente', type: 'boolean', options: ['default' => true])]
    private bool $customer = true;

    #[ORM\Column(name: 'cubrimiento', type: 'integer', nullable: true)]
    private ?int $coverage = null;

    #[ORM\Column(name: 'diasmaximo', type: 'integer', nullable: true)]
    private ?int $maxDays = null;

    #[ORM\Column(name: 'diasminimo', type: 'integer', nullable: true)]
    private ?int $minDays = null;

    #[ORM\ManyToOne(targetEntity: Headquarter::class)]
    #[ORM\JoinColumn(name: 'idpuntodispensacion', referencedColumnName: 'idpuntodispensacion')]
    private Headquarter $distributionCenter;

    #[ORM\Column(name: 'activo', type: 'boolean', options: ['default' => true])]
    private bool $active = true;

    #[ORM\Column(name: 'liquidacopago', type: 'boolean', options: ['default' => false])]
    private bool $payCopayment = false;

    #[ORM\Column(name: 'permiterotacion', type: 'boolean', options: ['default' => false])]
    private bool $allowRotated = false;

    #[ORM\Column(name: 'porcentajepesoerror', type: 'float', nullable: true)]
    private ?float $weightErrorPercentage = null;

    #[ORM\Column(name: 'altocosto', type: 'boolean', options: ['default' => false])]
    private bool $highCost = false;

    #[ORM\Column(name: 'fechainactividad', type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $inactivityDate = null;

    #[ORM\Column(name: 'estadoexpediente', type: 'boolean', options: ['default' => false])]
    private bool $recordStatus = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPivotUnitPresentation(): PivotUnitPresentation
    {
        return $this->pivotUnitPresentation;
    }

    public function setPivotUnitPresentation(PivotUnitPresentation $pivotUnitPresentation): PivotPresentationMedicalSupply
    {
        $this->pivotUnitPresentation = $pivotUnitPresentation;
        return $this;
    }

    public function getMedicalSupply(): MedicalSupply
    {
        return $this->medicalSupply;
    }

    public function setMedicalSupply(MedicalSupply $medicalSupply): PivotPresentationMedicalSupply
    {
        $this->medicalSupply = $medicalSupply;
        return $this;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): PivotPresentationMedicalSupply
    {
        $this->product = $product;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): PivotPresentationMedicalSupply
    {
        $this->description = $description;
        return $this;
    }

    public function isFractionable(): bool
    {
        return $this->fractionable;
    }

    public function setFractionable(bool $fractionable): PivotPresentationMedicalSupply
    {
        $this->fractionable = $fractionable;
        return $this;
    }

    public function isCustomer(): bool
    {
        return $this->customer;
    }

    public function setCustomer(bool $customer): void
    {
        $this->customer = $customer;
    }

    public function getCoverage(): ?int
    {
        return $this->coverage;
    }

    public function setCoverage(?int $coverage): PivotPresentationMedicalSupply
    {
        $this->coverage = $coverage;
        return $this;
    }

    public function getMaxDays(): ?int
    {
        return $this->maxDays;
    }

    public function setMaxDays(?int $maxDays): PivotPresentationMedicalSupply
    {
        $this->maxDays = $maxDays;
        return $this;
    }

    public function getMinDays(): ?int
    {
        return $this->minDays;
    }

    public function setMinDays(?int $minDays): PivotPresentationMedicalSupply
    {
        $this->minDays = $minDays;
        return $this;
    }

    public function getDistributionCenter(): Headquarter
    {
        return $this->distributionCenter;
    }

    public function setDistributionCenter(Headquarter $distributionCenter): PivotPresentationMedicalSupply
    {
        $this->distributionCenter = $distributionCenter;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): PivotPresentationMedicalSupply
    {
        $this->active = $active;
        return $this;
    }

    public function isPayCopayment(): bool
    {
        return $this->payCopayment;
    }

    public function setPayCopayment(bool $payCopayment): PivotPresentationMedicalSupply
    {
        $this->payCopayment = $payCopayment;
        return $this;
    }

    public function isAllowRotated(): bool
    {
        return $this->allowRotated;
    }

    public function setAllowRotated(bool $allowRotated): PivotPresentationMedicalSupply
    {
        $this->allowRotated = $allowRotated;
        return $this;
    }

    public function getWeightErrorPercentage(): ?float
    {
        return $this->weightErrorPercentage;
    }

    public function setWeightErrorPercentage(?float $weightErrorPercentage): PivotPresentationMedicalSupply
    {
        $this->weightErrorPercentage = $weightErrorPercentage;
        return $this;
    }

    public function isHighCost(): bool
    {
        return $this->highCost;
    }

    public function setHighCost(bool $highCost): PivotPresentationMedicalSupply
    {
        $this->highCost = $highCost;
        return $this;
    }

    public function getInactivityDate(): ?DateTimeImmutable
    {
        return $this->inactivityDate;
    }

    public function setInactivityDate(?DateTimeImmutable $inactivityDate): PivotPresentationMedicalSupply
    {
        $this->inactivityDate = $inactivityDate;
        return $this;
    }

    public function isRecordStatus(): bool
    {
        return $this->recordStatus;
    }

    public function setRecordStatus(bool $recordStatus): PivotPresentationMedicalSupply
    {
        $this->recordStatus = $recordStatus;
        return $this;
    }
}
