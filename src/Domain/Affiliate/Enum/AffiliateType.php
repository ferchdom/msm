<?php

namespace App\Domain\Affiliate\Enum;

use App\Domain\Shared\Enum\Eps;
use InvalidArgumentException;

enum AffiliateType: int
{
    case BENEFICIARIO = 1;

    case COTIZANTE = 2;

    case AFILIADO = 3;

    case BENEFICIARIO_ADICIONAL = 4;

    case NO_ASEGURADO = 5;

    case TOMADOR_AMPARADOR = 6;

    case PARTICULAR = 9;

    case BENEFICIARIO_CPE = 10;

    case COTIZANTE_CPE = 11;


    public static function fromExternal(mixed $value, Eps $code): self
    {
        $value = strtoupper(trim($value));
        $mapping = [
            Eps::COMPENSAR->value => [
                'BEN' => self::BENEFICIARIO,
                'COT' => self::COTIZANTE,
            ]
        ];

        if (!isset($mapping[$code->value][$value])) {
            throw new InvalidArgumentException("Valor no válido para el código {$code->value}: $value");
        }

        return $mapping[$code->value][$value];
    }
}
