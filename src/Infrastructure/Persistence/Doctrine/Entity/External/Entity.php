<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity()]
#[ORM\Table(name: 'entidad')]
class Entity
{
    #[ORM\Id]
    #[ORM\GeneratedValue()]
    #[ORM\Column(name: 'identidad', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'iddatoempresa', type: 'integer', options: ['default' => null])]
    private ?int $companyInformationId = null;

    #[ORM\Column(name: 'idtipodedocumento', type: 'integer')]
    private int $documentTypeId;

    #[ORM\Column(name: 'documento', type: 'string')]
    private string $documentNumber;

    #[ORM\Column(name: 'digitoverificacion', type: 'string', nullable: true)]
    private ?string $checkDigit = null;

    #[ORM\Column(name: 'primernombre', type: 'string', length: 60)]
    private string $firstName;

    #[ORM\Column(name: 'segundonombre', type: 'string', length: 60, nullable: true)]
    private ?string $middleName = null;

    #[ORM\Column(name: 'primerapellido', type: 'string', length: 60)]
    private string $lastname;

    #[ORM\Column(name: 'segundoapellido', type: 'string', length: 60)]
    private string $secondLastname;

    #[ORM\Column(name: 'nombrecomercial', type: 'string', nullable: true)]
    private ?string $tradeName = null;

    #[ORM\OneToOne(targetEntity: Affiliate::class, mappedBy: 'entity', cascade: ['persist', 'remove'])]
    private ?Affiliate $affiliate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyInformationId(): ?int
    {
        return $this->companyInformationId;
    }

    public function setCompanyInformationId(?int $companyInformationId): Entity
    {
        $this->companyInformationId = $companyInformationId;
        return $this;
    }

    public function getDocumentTypeId(): int
    {
        return $this->documentTypeId;
    }

    public function setDocumentTypeId(int $documentTypeId): Entity
    {
        $this->documentTypeId = $documentTypeId;
        return $this;
    }

    public function getDocumentNumber(): string
    {
        return $this->documentNumber;
    }

    public function setDocumentNumber(string $documentNumber): Entity
    {
        $this->documentNumber = $documentNumber;
        return $this;
    }

    public function getCheckDigit(): ?string
    {
        return $this->checkDigit;
    }

    public function setCheckDigit(?string $checkDigit): Entity
    {
        $this->checkDigit = $checkDigit;
        return $this;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): Entity
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    public function setMiddleName(?string $middleName): Entity
    {
        $this->middleName = $middleName;
        return $this;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): Entity
    {
        $this->lastname = $lastname;
        return $this;
    }

    public function getSecondLastname(): string
    {
        return $this->secondLastname;
    }

    public function setSecondLastname(string $secondLastname): Entity
    {
        $this->secondLastname = $secondLastname;
        return $this;
    }

    public function getTradeName(): ?string
    {
        return $this->tradeName;
    }

    public function setTradeName(?string $tradeName): Entity
    {
        $this->tradeName = $tradeName;
        return $this;
    }

    public function getAffiliate(): ?Affiliate
    {
        return $this->affiliate;
    }

    public function setAffiliate(?Affiliate $affiliate): Entity
    {
        if ($affiliate !== null && $affiliate->getEntity() !== $this) {
            $affiliate->setEntity($this);
        }
        $this->affiliate = $affiliate;
        return $this;
    }
}
