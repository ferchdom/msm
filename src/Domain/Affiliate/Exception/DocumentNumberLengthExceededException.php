<?php

namespace App\Domain\Affiliate\Exception;

use InvalidArgumentException;

class DocumentNumberLengthExceededException extends InvalidArgumentException
{
    public function __construct(int $min, int $max, string $message = "La longitud del documento ha superado el máximo o mínimo permitido.")
    {
        parent::__construct(
            sprintf('%s. Min: %d, Max: %d', $message, $min, $max),
        );
    }
}
