<?php

namespace App\Domain\Affiliate\Exception;

use InvalidArgumentException;

class CheckDigitMismatchException extends InvalidArgumentException
{
    public function __construct(string $message = "El digito verificador no coincide.")
    {
        parent::__construct($message);
    }
}
