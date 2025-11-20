<?php

namespace App\Presentation\DataTransfer\Request\Components;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(schema: "MedicineDataTransfer")]
class MedicineComponent
{
    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $code;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $name;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $presentation;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $dosage;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $administrationRoute;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $administrationFrequency;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $duration;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("integer")]
    public int $quantity;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $unitOfMeasure;
}
