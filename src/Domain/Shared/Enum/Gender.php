<?php

namespace App\Domain\Shared\Enum;

enum Gender : string
{
    case MALE = 'm';

    case FEMALE = 'f';

    case OTHER = 'i';

    public static function fromExternal(mixed $value, Eps $code): self
    {
        $value = strtoupper(trim($value));
        $mapping = [
            Eps::COMPENSAR->value => [
                'F' => self::FEMALE,
                'M' => self::MALE,
            ]
        ];

        if (!isset($mapping[$code->value][$value])) {
            throw new \InvalidArgumentException("Valor no válido para el código {$code->value}: $value");
        }

        return $mapping[$code->value][$value];
    }
}
