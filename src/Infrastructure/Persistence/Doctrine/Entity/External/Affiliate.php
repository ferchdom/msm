<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use App\Domain\Affiliate\Repository\AffiliateRepositoryInterface;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AffiliateRepositoryInterface::class)]
#[ORM\Table(name: 'afiliado')]
class Affiliate
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idafiliado', type: 'integer')]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Entity::class, inversedBy: 'affiliate')]
    #[ORM\JoinColumn(name: 'identidad', referencedColumnName: 'identidad', nullable: false, onDelete: 'RESTRICT')]
    private ?Entity $entity = null;

    #[ORM\OneToMany(targetEntity: PivotAffiliateAgreement::class, mappedBy: 'affiliate', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $affiliateAgreement;

    #[ORM\Column(name: 'idtipoafiliado', type: 'integer')]
    private int $affiliateTypeId;

    #[ORM\Column(name: 'sexo', type: 'string', length: 1)]
    private string $gender;

    #[ORM\Column(name: 'fechanacimiento', type: 'datetime_immutable')]
    private DateTimeImmutable $birthDate;

    #[ORM\Column(name: 'correo', type: 'string', length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'telefonofijo', type: 'string', length: 45, nullable: true)]
    private ?string $landlinePhoneNumber = null;

    #[ORM\Column(name: 'telefonocelular', type: 'string', length: 45, nullable: true)]
    private ?string $mobilePhoneNumber = null;

    #[ORM\Column(name: 'direccion', type: 'string', length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(name: 'idmunicipio', type: 'integer')]
    private int $municipalityId;

    #[ORM\Column(name: 'idmunicipioatencion', type: 'integer')]
    private int $municipalityServiceId;

    #[ORM\Column(name: 'idregimensalud', type: 'integer')]
    private int $healthRegimeId;

    #[ORM\Column(name: 'estado', type: 'smallint', options: ['default' => 1])]
    private bool $active = true;

    #[ORM\Column(name: 'regimen', type: 'string')]
    private ?string $regime = null;

    #[ORM\Column(name: 'recaudo', type: 'smallint', options: ['default' => 0])]
    private ?bool $collection = null;

    #[ORM\Column(name: 'actualizado', type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP'])]
    private DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->updatedAt = new DateTimeImmutable();
        $this->affiliateAgreement = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEntity(): ?Entity
    {
        return $this->entity;
    }

    public function setEntity(?Entity $entity): Affiliate
    {
        $this->entity = $entity;
        return $this;
    }

    public function getAffiliateTypeId(): int
    {
        return $this->affiliateTypeId;
    }

    public function setAffiliateTypeId(int $affiliateTypeId): Affiliate
    {
        $this->affiliateTypeId = $affiliateTypeId;
        return $this;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function setGender(string $gender): Affiliate
    {
        $this->gender = $gender;
        return $this;
    }

    public function getBirthDate(): DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(DateTimeImmutable $birthDate): Affiliate
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): Affiliate
    {
        $this->email = $email;
        return $this;
    }

    public function getLandlinePhoneNumber(): ?string
    {
        return $this->landlinePhoneNumber;
    }

    public function setLandlinePhoneNumber(?string $landlinePhoneNumber): Affiliate
    {
        $this->landlinePhoneNumber = $landlinePhoneNumber;
        return $this;
    }

    public function getMobilePhoneNumber(): ?string
    {
        return $this->mobilePhoneNumber;
    }

    public function setMobilePhoneNumber(?string $mobilePhoneNumber): Affiliate
    {
        $this->mobilePhoneNumber = $mobilePhoneNumber;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): Affiliate
    {
        $this->address = $address;
        return $this;
    }

    public function getMunicipalityId(): int
    {
        return $this->municipalityId;
    }

    public function setMunicipalityId(int $municipalityId): Affiliate
    {
        $this->municipalityId = $municipalityId;
        return $this;
    }

    public function getMunicipalityServiceId(): int
    {
        return $this->municipalityServiceId;
    }

    public function setMunicipalityServiceId(int $municipalityServiceId): Affiliate
    {
        $this->municipalityServiceId = $municipalityServiceId;
        return $this;
    }

    public function getHealthRegimeId(): int
    {
        return $this->healthRegimeId;
    }

    public function setHealthRegimeId(int $healthRegimeId): Affiliate
    {
        $this->healthRegimeId = $healthRegimeId;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getRegime(): ?string
    {
        return $this->regime;
    }

    public function setRegime(?string $regime): Affiliate
    {
        $this->regime = $regime;
        return $this;
    }

    public function getCollection(): ?bool
    {
        return $this->collection;
    }

    public function setCollection(?bool $collection): Affiliate
    {
        $this->collection = $collection;
        return $this;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getAffiliateAgreement(): Collection
    {
        return $this->affiliateAgreement;
    }

    public function addAffiliateAgreement(PivotAffiliateAgreement $affiliateAgreement): Affiliate
    {
        if (!$this->affiliateAgreement->contains($affiliateAgreement)) {
            $this->affiliateAgreement->add($affiliateAgreement);

            $affiliateAgreement->setAffiliate($this);
        }

        return $this;
    }
}
