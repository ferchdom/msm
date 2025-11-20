<?php

namespace App\Domain\Affiliate\Exception;

class DocumentTypeAgeMismatchException extends \InvalidArgumentException
{
    public function __construct(string $message = "")
    {
        parent::__construct($message);
    }
}
