<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'formula')]
class Prescription
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idformula', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'idparametrodocumento', type: 'integer')]
    private int $documentParameterId = 4;

    #[ORM\Column(name: 'idtipodemovimiento', type: 'integer')]
    private int $movementTypeId = 7;

    #[ORM\Column(name: 'iddiagnostico', type: 'integer')]
    private int $diagnosisId;

    #[ORM\Column(name: 'idcontrato', type: 'integer')]
    private int $contractId;

    #[ORM\Column(name: 'idmedico', type: 'integer')]
    private int $doctorId;

    #[ORM\Column(name: 'idafiliado', type: 'integer')]
    private int $affiliateId;

    #[ORM\Column(name: 'idservicio', type: 'integer')]
    private int $serviceId;

    #[ORM\Column(name: 'idpaquete', type: 'integer')]
    private int $packageId;

    #[ORM\Column(name: 'fechaformula', type: 'datetime_immutable')]
    private DateTimeImmutable $date;

    #[ORM\Column(name: 'idformulaestado', type: 'integer')]
    private int $status = 1;

    #[ORM\Column(name: 'codigo', type: 'string')]
    private string $code;

    #[ORM\Column(name: 'codigoalterno', type: 'integer')]
    private string $alternativeCode;

    #[ORM\Column(name: 'valorcuotaafiliado', type: 'float', options: ['default' => 0])]
    private float $affiliateFeeAmount = 0;

    #[ORM\Column(name: 'valorcuotaformula', type: 'float', options: ['default' => 0])]
    private float $affiliateFeePrescriptionAmount = 0;

    #[ORM\Column(name: 'valorcopago', type: 'float', options: ['default' => 0])]
    private float $affiliateCopaymentAmount = 0;

    #[ORM\Column(name: 'valorcopagoformula', type: 'float', options: ['default' => 0])]
    private float $copaymentPrescriptionAmount = 0;

    #[ORM\Column(name: 'consecutivo', type: 'string', options: ['default' => null])]
    private ?string $packageSequenceNumber = null;

    #[ORM\Column(name: 'formulamanual', type: 'boolean', options: ['default' => false])]
    private bool $manualPrescription = false;

    #[ORM\Column(name: 'validarconsecutivopaquete', type: 'string', options: ['default' => null])]
    private ?string $validatePackageSequenceNumber = null;

    #[ORM\Column(name: 'tipopickingformula', type: 'smallint')]
    private int $prescriptionPickingType = 0;

    #[ORM\Column(name: 'fecharegistro', type: 'datetime_immutable', options: ['default' => 'CURRENT_TIMESTAMP'])]
    private DateTimeImmutable $createdAt;

    #[ORM\Column(name: 'fechagrabada', type: 'datetime_immutable')]
    private ?DateTimeImmutable $closedAt = null;

    #[ORM\Column(name: 'fechaanulado', type: 'datetime_immutable')]
    private ?DateTimeImmutable $canceledAt = null;

    #[ORM\Column(name: 'idcajapuntodispensacion', type: 'integer')]
    private int $pharmacyCashRegisterId;

    #[ORM\Column(name: 'idusuarioscreo', type: 'integer')]
    private int $userIdCreates = 1;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDocumentParameterId(): int
    {
        return $this->documentParameterId;
    }

    public function setDocumentParameterId(int $documentParameterId): Prescription
    {
        $this->documentParameterId = $documentParameterId;
        return $this;
    }

    public function getMovementTypeId(): int
    {
        return $this->movementTypeId;
    }

    public function setMovementTypeId(int $movementTypeId): Prescription
    {
        $this->movementTypeId = $movementTypeId;
        return $this;
    }

    public function getDiagnosisId(): int
    {
        return $this->diagnosisId;
    }

    public function setDiagnosisId(int $diagnosisId): Prescription
    {
        $this->diagnosisId = $diagnosisId;
        return $this;
    }

    public function getContractId(): int
    {
        return $this->contractId;
    }

    public function setContractId(int $contractId): Prescription
    {
        $this->contractId = $contractId;
        return $this;
    }

    public function getDoctorId(): int
    {
        return $this->doctorId;
    }

    public function setDoctorId(int $doctorId): Prescription
    {
        $this->doctorId = $doctorId;
        return $this;
    }

    public function getAffiliateId(): int
    {
        return $this->affiliateId;
    }

    public function setAffiliateId(int $affiliateId): Prescription
    {
        $this->affiliateId = $affiliateId;
        return $this;
    }

    public function getServiceId(): int
    {
        return $this->serviceId;
    }

    public function setServiceId(int $serviceId): Prescription
    {
        $this->serviceId = $serviceId;
        return $this;
    }

    public function getPackageId(): int
    {
        return $this->packageId;
    }

    public function setPackageId(int $packageId): Prescription
    {
        $this->packageId = $packageId;
        return $this;
    }

    public function getDate(): DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(DateTimeImmutable $date): Prescription
    {
        $this->date = $date;
        return $this;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): Prescription
    {
        $this->code = $code;
        return $this;
    }

    public function getAlternativeCode(): string
    {
        return $this->alternativeCode;
    }

    public function setAlternativeCode(string $alternativeCode): Prescription
    {
        $this->alternativeCode = $alternativeCode;
        return $this;
    }

    public function getAffiliateFeeAmount(): float
    {
        return $this->affiliateFeeAmount;
    }

    public function setAffiliateFeeAmount(float $affiliateFeeAmount): Prescription
    {
        $this->affiliateFeeAmount = $affiliateFeeAmount;
        return $this;
    }

    public function getAffiliateFeePrescriptionAmount(): float
    {
        return $this->affiliateFeePrescriptionAmount;
    }

    public function setAffiliateFeePrescriptionAmount(float $affiliateFeePrescriptionAmount): Prescription
    {
        $this->affiliateFeePrescriptionAmount = $affiliateFeePrescriptionAmount;
        return $this;
    }

    public function getAffiliateCopaymentAmount(): float
    {
        return $this->affiliateCopaymentAmount;
    }

    public function setAffiliateCopaymentAmount(float $affiliateCopaymentAmount): Prescription
    {
        $this->affiliateCopaymentAmount = $affiliateCopaymentAmount;
        return $this;
    }

    public function getCopaymentPrescriptionAmount(): float
    {
        return $this->copaymentPrescriptionAmount;
    }

    public function setCopaymentPrescriptionAmount(float $copaymentPrescriptionAmount): Prescription
    {
        $this->copaymentPrescriptionAmount = $copaymentPrescriptionAmount;
        return $this;
    }

    public function getPackageSequenceNumber(): ?string
    {
        return $this->packageSequenceNumber;
    }

    public function setPackageSequenceNumber(?string $packageSequenceNumber): Prescription
    {
        $this->packageSequenceNumber = $packageSequenceNumber;
        return $this;
    }

    public function isManualPrescription(): bool
    {
        return $this->manualPrescription;
    }

    public function setManualPrescription(bool $manualPrescription): Prescription
    {
        $this->manualPrescription = $manualPrescription;
        return $this;
    }

    public function getValidatePackageSequenceNumber(): ?string
    {
        return $this->validatePackageSequenceNumber;
    }

    public function setValidatePackageSequenceNumber(?string $validatePackageSequenceNumber): Prescription
    {
        $this->validatePackageSequenceNumber = $validatePackageSequenceNumber;
        return $this;
    }

    public function getPrescriptionPickingType(): int
    {
        return $this->prescriptionPickingType;
    }

    public function setPrescriptionPickingType(int $prescriptionPickingType): Prescription
    {
        $this->prescriptionPickingType = $prescriptionPickingType;
        return $this;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeImmutable $createdAt): Prescription
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getClosedAt(): ?DateTimeImmutable
    {
        return $this->closedAt;
    }

    public function setClosedAt(?DateTimeImmutable $closedAt): Prescription
    {
        $this->closedAt = $closedAt;
        return $this;
    }

    public function getCanceledAt(): ?DateTimeImmutable
    {
        return $this->canceledAt;
    }

    public function setCanceledAt(?DateTimeImmutable $canceledAt): Prescription
    {
        $this->canceledAt = $canceledAt;
        return $this;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): Prescription
    {
        $this->status = $status;
        return $this;
    }

    public function getPharmacyCashRegisterId(): int
    {
        return $this->pharmacyCashRegisterId;
    }

    public function setPharmacyCashRegisterId(int $pharmacyCashRegisterId): Prescription
    {
        $this->pharmacyCashRegisterId = $pharmacyCashRegisterId;
        return $this;
    }

    public function getUserIdCreates(): int
    {
        return $this->userIdCreates;
    }

    public function setUserIdCreates(int $userIdCreates): Prescription
    {
        $this->userIdCreates = $userIdCreates;
        return $this;
    }
}
