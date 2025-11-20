<?php

namespace App\Domain\Affiliate\Exception;

class AffiliateNotFoundException extends \Exception
{
    public function __construct(string $message = "")
    {
        parent::__construct($message);
    }
}
