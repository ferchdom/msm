<?php

namespace App\Domain\Affiliate\Exception;

class DocumentTypeFormatException extends \InvalidArgumentException
{
    public function __construct(string $message = "")
    {
        parent::__construct($message);
    }
}
