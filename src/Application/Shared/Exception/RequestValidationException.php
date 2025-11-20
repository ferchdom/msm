<?php

namespace App\Application\Shared\Exception;

use Ds\Map;
use RuntimeException;

class RequestValidationException extends RuntimeException
{
    private Map $constraints;

    public function __construct(Map $constraints, string $message = 'Validations failed')
    {
        $this->constraints = $constraints;
        parent::__construct($message);
    }

    public function getConstraints(): Map
    {
        return $this->constraints;
    }
}
