<?php

namespace App\Domain\Affiliate\Enum;

use App\Domain\Shared\Enum\Eps;
use InvalidArgumentException;

enum HealthRegime: int
{
    case SUBSIDIADO = 1;

    case CONTRIBUTIVO = 2;

    case ESPECIAL = 3;

    case NO_AFILIADO = 4;

    case EXCEPCION = 5;

    case ARL = 6;

    case SOAT = 7;

    case AFP = 8;

    public static function fromExternal(mixed $value, Eps $code): self
    {
        $value = strtoupper(trim($value));
        $mapping = [
            Eps::COMPENSAR->value => [
                'CONTRIBUTIVO' => self::SUBSIDIADO,
                'SUBSIDIADO' => self::CONTRIBUTIVO,
            ]
        ];

        if (!isset($mapping[$code->value][$value])) {
            throw new InvalidArgumentException("Valor no válido para el código {$code->value}: $value");
        }

        return $mapping[$code->value][$value];
    }
}
