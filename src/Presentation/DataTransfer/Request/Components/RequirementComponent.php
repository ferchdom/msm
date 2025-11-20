<?php

namespace App\Presentation\DataTransfer\Request\Components;

use OpenApi\Attributes as OA;
use Symfony\Component\Validator\Constraints as Assert;

#[OA\Schema(schema: "RequirementComponent")]
class RequirementComponent
{
    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $type;

    #[OA\Property()]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $data;

    #[OA\Property(type: "string")]
    #[Assert\NotBlank()]
    #[Assert\Type("string")]
    public string $concept;
}
