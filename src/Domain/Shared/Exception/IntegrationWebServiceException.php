<?php

namespace App\Domain\Shared\Exception;

use Exception;

class IntegrationWebServiceException extends Exception
{
    public function __construct(string $message = "")
    {
        parent::__construct($message);
    }
}
