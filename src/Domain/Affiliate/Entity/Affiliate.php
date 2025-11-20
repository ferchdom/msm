<?php

namespace App\Domain\Affiliate\Entity;

use App\Domain\Affiliate\Enum\AffiliateStatus;
use App\Domain\Affiliate\Enum\AffiliateType;
use App\Domain\Affiliate\Enum\HealthRegime;
use App\Domain\Affiliate\Exception\DocumentTypeAgeMismatchException;
use App\Domain\Affiliate\ValueObject\AffiliateId;
use App\Domain\Affiliate\ValueObject\CollectDetailId;
use App\Domain\Pharmacy\Entity\PharmacyLocation;
use App\Domain\Pharmacy\ValueObject\PharmacyId;
use App\Domain\Shared\Enum\Eps;
use App\Domain\Shared\Enum\Gender;
use App\Domain\Shared\ValueObject\ContractId;
use App\Domain\Shared\ValueObject\IdentificationDocument;
use DateTimeImmutable;

final class Affiliate
{
    private AffiliateId $id;

    private AffiliateStatus $status;

    private Eps $epsCode;

    private string $name;

    private ?string $middleName;

    private string $lastname;

    private string $secondLastname;

    private IdentificationDocument $identificationDocument;

    private Gender $gender;

    private DateTimeImmutable $birthdate;

    private string $email;

    private string $phone;

    private string $landlinePhoneNumber;

    private string $address;

    private HealthRegime $healthRegime;

    private AffiliateType $affiliateType;

    private string $municipality;

    private string $municipalityService;

    private bool $active;

    private ContractId $contractId;

    private CollectDetailId $collectDetailId;

    private PharmacyId $pharmacyId;

    private PharmacyLocation $pharmacyLocation;

    public function __construct(
        ?AffiliateId           $id = null,
        Eps                    $epsCode,
        string                 $name,
        ?string                $middleName = null,
        string                 $lastname,
        string                 $secondLastname,
        IdentificationDocument $identificationDocument,
        Gender                 $gender,
        DateTimeImmutable      $birthdate,
        string                 $email,
        string                 $phone,
        string                 $landlinePhoneNumber,
        string                 $address,
        HealthRegime           $healthRegime,
        AffiliateType          $affiliateType,
        string                 $municipality,
        string                 $municipalityService,
        bool                   $active,
        ContractId             $contractId,
        CollectDetailId        $collectDetailId,
        PharmacyLocation       $pharmacyLocation,
        ?PharmacyId            $pharmacyId = null,
    )
    {
        $this->id = $id ?? AffiliateId::none();
        $this->epsCode = $epsCode;
        $this->name = $name;
        $this->middleName = $middleName;
        $this->lastname = $lastname;
        $this->secondLastname = $secondLastname;
        $this->identificationDocument = $identificationDocument;
        $this->gender = $gender;
        $this->birthdate = $birthdate;
        $this->email = $email;
        $this->phone = $phone;
        $this->landlinePhoneNumber = $landlinePhoneNumber;
        $this->address = $address;
        $this->healthRegime = $healthRegime;
        $this->affiliateType = $affiliateType;
        $this->municipality = $municipality;
        $this->municipalityService = $municipalityService;
        $this->active = $active;
        $this->contractId = $contractId;
        $this->collectDetailId = $collectDetailId;
        $this->pharmacyId = $pharmacyId ?? PharmacyId::none();
        $this->pharmacyLocation = $pharmacyLocation;

        $this->validate();
    }

    private function validate(): void
    {
        $this->ensureDocumentTypeMatchesAge();
    }

    private function ensureDocumentTypeMatchesAge(): void
    {
        $age = $this->birthdate->diff(new DateTimeImmutable())->y;
        $type = $this->identificationDocument->getType();
        $range = $type->getAgeRange();

        if ($type->isValidForMinors() && is_array($range) && ($age < $range['min'] || $age > $range['max'])) {
            throw new DocumentTypeAgeMismatchException(
                sprintf(
                    'El tipo de documento "%s" no es válido para la edad (%d años). Rango permitido: [%d, %d]',
                    $type->abbreviation(), $age, $range['min'], $range['max']
                )
            );
        }
    }

    public function getId(): AffiliateId
    {
        return $this->id;
    }

    public function setId(AffiliateId $id): void
    {
        $this->id = $id;
    }

    public function getEpsCode(): Eps
    {
        return $this->epsCode;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getMiddleName(): ?string
    {
        return $this->middleName;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function getSecondLastname(): string
    {
        return $this->secondLastname;
    }

    public function getIdentificationDocument(): IdentificationDocument
    {
        return $this->identificationDocument;
    }

    public function getGender(): Gender
    {
        return $this->gender;
    }

    public function getBirthdate(): DateTimeImmutable
    {
        return $this->birthdate;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getLandlinePhoneNumber(): string
    {
        return $this->landlinePhoneNumber;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getHealthRegime(): HealthRegime
    {
        return $this->healthRegime;
    }

    public function getAffiliateType(): AffiliateType
    {
        return $this->affiliateType;
    }

    public function getMunicipality(): string
    {
        return $this->municipality;
    }

    public function getMunicipalityService(): string
    {
        return $this->municipalityService;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function getContractId(): ContractId
    {
        return $this->contractId;
    }

    public function getCollectDetailId(): CollectDetailId
    {
        return $this->collectDetailId;
    }

    public function getPharmacyId(): PharmacyId
    {
        return $this->pharmacyId;
    }

    public function assignPharmacy(PharmacyId $pharmacyId): void
    {
        $this->pharmacyId = $pharmacyId;
    }

    public function getFullName(): string
    {
        if (!is_null($this->middleName)) {
            return $this->name . ' ' . $this->middleName . ' ' . $this->lastname . ' ' . $this->secondLastname;
        }
        return $this->name . ' ' . $this->lastname . ' ' . $this->secondLastname;
    }

    public function getPartialName(): string
    {
        return $this->name . ' ' . $this->lastname;
    }

    public function getPharmacyLocation(): PharmacyLocation
    {
        return $this->pharmacyLocation;
    }
}
