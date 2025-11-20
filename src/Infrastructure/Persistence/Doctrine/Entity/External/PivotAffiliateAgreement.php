<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity()]
#[ORM\Table(name: 'relafiliadocontrato')]
class PivotAffiliateAgreement
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idrelafiliadocontrato', type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Affiliate::class, inversedBy: 'affiliateAgreement')]
    #[ORM\JoinColumn(name: 'idafiliado', referencedColumnName: 'idafiliado', nullable: false, onDelete: 'RESTRICT')]
    private ?Affiliate $affiliate = null;

    #[ORM\Column(name: 'idcontrato', type: 'integer')]
    private int $contractId;

    #[ORM\Column(name: 'idcuotadetalle', type: 'integer')]
    private int $collectDetailId;

    #[ORM\Column(name: 'estado', type: 'boolean', options: ['default' => true])]
    private ?bool $active = true;

    #[ORM\Column(name: 'idpuntodispensacion', type: 'integer')]
    private int $pharmacyId;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAffiliate(): ?Affiliate
    {
        return $this->affiliate;
    }

    public function setAffiliate(?Affiliate $affiliate): PivotAffiliateAgreement
    {
        $this->affiliate = $affiliate;
        return $this;
    }

    public function getContractId(): int
    {
        return $this->contractId;
    }

    public function setContractId(int $contractId): PivotAffiliateAgreement
    {
        $this->contractId = $contractId;
        return $this;
    }

    public function getCollectDetailId(): int
    {
        return $this->collectDetailId;
    }

    public function setCollectDetailId(int $collectDetailId): PivotAffiliateAgreement
    {
        $this->collectDetailId = $collectDetailId;
        return $this;
    }

    public function getActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(?bool $active): PivotAffiliateAgreement
    {
        $this->active = $active;
        return $this;
    }

    public function getPharmacyId(): int
    {
        return $this->pharmacyId;
    }

    public function setPharmacyId(int $pharmacyId): PivotAffiliateAgreement
    {
        $this->pharmacyId = $pharmacyId;
        return $this;
    }
}
