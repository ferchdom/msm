<?php

namespace App\Application\Product\Exception;

class NonProductContractedProductsException extends \RuntimeException
{
    public function __construct(string $message = "No existen productos contratados")
    {
        parent::__construct($message);
    }
}
