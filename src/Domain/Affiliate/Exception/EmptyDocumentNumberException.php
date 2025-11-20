<?php

namespace App\Domain\Affiliate\Exception;

class EmptyDocumentNumberException extends \InvalidArgumentException
{
    public function __construct(string $message = "El número de documento no puede estar vacío.")
    {
        parent::__construct($message);
    }
}
