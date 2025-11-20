<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'relmedicamentopresentacion')]
class PivotPresentationMedicine
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idrelmedicamentopresentacion', type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: PivotUnitPresentation::class, inversedBy: 'pivotPresentationMedicine')]
    #[ORM\JoinColumn(name: 'idrelpresentacionunidad', referencedColumnName: 'idrelpresentacionunidad')]
    private PivotUnitPresentation $pivotUnitPresentation;

    #[ORM\Column(name: 'cum', type: 'string', length: 15)]
    private string $cum;

    #[ORM\ManyToOne(targetEntity: Medicine::class, inversedBy: 'pivotPresentationMedicine')]
    #[ORM\JoinColumn(name: 'idmedicamento', referencedColumnName: 'idmedicamento')]
    private Medicine $medicine;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'pivotPresentationMedicine')]
    #[ORM\JoinColumn(name: 'idrelmedicamentopresentacion', referencedColumnName: 'idrelmedicamentopresentacion')]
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

    #[ORM\Column(name: 'porcentajepesoerror', type: 'float', nullable: true)]
    private ?float $weightErrorPercentage = null;

    #[ORM\Column(name: 'cantidadblister', type: 'integer', nullable: true)]
    private ?int $numberBlisterPacksPresentation = null;

    #[ORM\Column(name: 'unidadblister', type: 'integer', nullable: true)]
    private ?int $unitsBlisterPack = null;

    #[ORM\Column(name: 'activo', type: 'boolean', options: ['default' => true])]
    private bool $active = true;

    #[ORM\Column(name: 'permiterotacion', type: 'boolean', options: ['default' => false])]
    private bool $allowRotated = false;

    #[ORM\Column(name: 'altocosto', type: 'boolean', options: ['default' => false])]
    private bool $highCost = false;

    #[ORM\Column(name: 'ium', type: 'string', length: 20, nullable: true)]
    private ?string $ium = null;

    #[ORM\Column(name: 'estrechomargen', type: 'boolean', options: ['default' => false])]
    private bool $narrowTherapeuticIndex = false;

    #[ORM\Column(name: 'marcaespecifica', type: 'boolean', options: ['default' => false])]
    private bool $brandName = false;

    #[ORM\Column(name: 'fechainactividad', type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $inactivityDate = null;

    #[ORM\Column(name: 'estadocum', type: 'boolean', options: ['default' => false])]
    private bool $cumStatus = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCum(): string
    {
        return $this->cum;
    }

    public function setCum(string $cum): PivotPresentationMedicine
    {
        $this->cum = $cum;
        return $this;
    }

    public function getMedicine(): Medicine
    {
        return $this->medicine;
    }

    public function setMedicine(Medicine $medicine): PivotPresentationMedicine
    {
        $this->medicine = $medicine;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): PivotPresentationMedicine
    {
        $this->description = $description;
        return $this;
    }

    public function isFractionable(): bool
    {
        return $this->fractionable;
    }

    public function setFractionable(bool $fractionable): PivotPresentationMedicine
    {
        $this->fractionable = $fractionable;
        return $this;
    }

    public function isCustomer(): bool
    {
        return $this->customer;
    }

    public function setCustomer(bool $customer): PivotPresentationMedicine
    {
        $this->customer = $customer;
        return $this;
    }

    public function getCoverage(): ?int
    {
        return $this->coverage;
    }

    public function setCoverage(?int $coverage): PivotPresentationMedicine
    {
        $this->coverage = $coverage;
        return $this;
    }

    public function getMaxDays(): ?int
    {
        return $this->maxDays;
    }

    public function setMaxDays(?int $maxDays): PivotPresentationMedicine
    {
        $this->maxDays = $maxDays;
        return $this;
    }

    public function getMinDays(): ?int
    {
        return $this->minDays;
    }

    public function setMinDays(?int $minDays): PivotPresentationMedicine
    {
        $this->minDays = $minDays;
        return $this;
    }

    public function getDistributionCenter(): Headquarter
    {
        return $this->distributionCenter;
    }

    public function setDistributionCenter(Headquarter $distributionCenter): PivotPresentationMedicine
    {
        $this->distributionCenter = $distributionCenter;
        return $this;
    }

    public function getWeightErrorPercentage(): ?float
    {
        return $this->weightErrorPercentage;
    }

    public function setWeightErrorPercentage(?float $weightErrorPercentage): PivotPresentationMedicine
    {
        $this->weightErrorPercentage = $weightErrorPercentage;
        return $this;
    }

    public function getNumberBlisterPacksPresentation(): ?int
    {
        return $this->numberBlisterPacksPresentation;
    }

    public function setNumberBlisterPacksPresentation(?int $numberBlisterPacksPresentation): PivotPresentationMedicine
    {
        $this->numberBlisterPacksPresentation = $numberBlisterPacksPresentation;
        return $this;
    }

    public function getUnitsBlisterPack(): ?int
    {
        return $this->unitsBlisterPack;
    }

    public function setUnitsBlisterPack(?int $unitsBlisterPack): PivotPresentationMedicine
    {
        $this->unitsBlisterPack = $unitsBlisterPack;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): PivotPresentationMedicine
    {
        $this->active = $active;
        return $this;
    }

    public function isAllowRotated(): bool
    {
        return $this->allowRotated;
    }

    public function setAllowRotated(bool $allowRotated): PivotPresentationMedicine
    {
        $this->allowRotated = $allowRotated;
        return $this;
    }

    public function isHighCost(): bool
    {
        return $this->highCost;
    }

    public function setHighCost(bool $highCost): PivotPresentationMedicine
    {
        $this->highCost = $highCost;
        return $this;
    }

    public function getIum(): ?string
    {
        return $this->ium;
    }

    public function setIum(?string $ium): PivotPresentationMedicine
    {
        $this->ium = $ium;
        return $this;
    }

    public function isNarrowTherapeuticIndex(): bool
    {
        return $this->narrowTherapeuticIndex;
    }

    public function setNarrowTherapeuticIndex(bool $narrowTherapeuticIndex): PivotPresentationMedicine
    {
        $this->narrowTherapeuticIndex = $narrowTherapeuticIndex;
        return $this;
    }

    public function isBrandName(): bool
    {
        return $this->brandName;
    }

    public function setBrandName(bool $brandName): PivotPresentationMedicine
    {
        $this->brandName = $brandName;
        return $this;
    }

    public function getInactivityDate(): ?\DateTimeImmutable
    {
        return $this->inactivityDate;
    }

    public function setInactivityDate(?\DateTimeImmutable $inactivityDate): PivotPresentationMedicine
    {
        $this->inactivityDate = $inactivityDate;
        return $this;
    }

    public function isCumStatus(): bool
    {
        return $this->cumStatus;
    }

    public function setCumStatus(bool $cumStatus): PivotPresentationMedicine
    {
        $this->cumStatus = $cumStatus;
        return $this;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): PivotPresentationMedicine
    {
        $this->product = $product;
        return $this;
    }
}
