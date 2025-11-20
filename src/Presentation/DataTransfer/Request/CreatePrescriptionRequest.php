<?php

namespace App\Presentation\DataTransfer\Request;

use App\Presentation\DataTransfer\Request\Components\MedicineComponent;
use App\Presentation\DataTransfer\Request\Components\RequirementComponent;
use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;
use Nelmio\ApiDocBundle\Attribute\Model;

#[OA\Schema(schema: "CreatePrescriptionRequest")]
class CreatePrescriptionRequest
{
    #[OA\Property(type: "string", format: "date-time")]
    #[Assert\NotBlank]
    #[Assert\DateTime]
    public string $date;

    #[OA\Property()]
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $eps;

    #[OA\Property()]
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $ips;

    #[OA\Property()]
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $patientIdType;

    #[OA\Property()]
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    #[Assert\Length(min: 3)]
    public string $patientIdNumber;

    #[OA\Property()]
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $physicianName;

    #[OA\Property()]
    #[Assert\NotBlank]
    #[Assert\Type('string')]
    public string $physicianMedicalLicenseNumber;

    #[OA\Property(
        type: "array",
        items: new OA\Items(type: "string")
    )]
    #[Assert\NotNull]
    #[Assert\Type('array')]
    #[Assert\All(new Assert\Type('string'))]
    public ?array $cie10Codes = null;

    #[OA\Property(
        type: "array",
        items: new OA\Items(ref: new Model(type: MedicineComponent::class))
    )]
    #[Assert\NotNull]
    #[Assert\Type('array')]
    #[Assert\Count(min: 1)]
    public ?array $medicaments = null;

    #[OA\Property(
        type: "array",
        items: new OA\Items(ref: new Model(type: RequirementComponent::class))
    )]
    #[Assert\NotNull]
    #[Assert\Type('array')]
    #[Assert\Count(min: 1)]
    public ?array $requirements = null;
}
