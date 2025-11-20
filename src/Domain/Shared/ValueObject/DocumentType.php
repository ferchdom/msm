<?php

namespace App\Domain\Shared\ValueObject;

use App\Domain\Shared\Enum\Eps;
use InvalidArgumentException;

enum DocumentType: int
{
    case CEDULA_CIUDADANIA = 1;

    case TARJETA_IDENTIDAD = 2;

    case PASAPORTE = 3;

    case CEDULA_EXTRANJERIA = 4;

    case REGISTRO_CIVIL = 5;

    case NIT = 6;

    case PERMISO_ESPECIAL_PERMANENCIA = 7;

    case CARNET_DIPLOMATICO = 9;

    case CERTIFICADO_NACIDO_VIVO = 10;

    case NUMERO_UNICO_IDENTIFICACION_PERSONAL = 12;

    case SALVOCONDUCTO = 13;

    case PERMISO_PROTECCION_TEMPORAL = 19;

    case PASAPORTE_ONU = 17;

    public static function fromAbbreviation(string $abbreviation): self
    {
        return match (strtoupper($abbreviation)) {
            'CC' => self::CEDULA_CIUDADANIA,
            'CE' => self::CEDULA_EXTRANJERIA,
            'TI' => self::TARJETA_IDENTIDAD,
            'PP' => self::PASAPORTE,
            'NIT' => self::NIT,
            'RC' => self::REGISTRO_CIVIL,
            'PEP' => self::PERMISO_ESPECIAL_PERMANENCIA,
            'CD' => self::CARNET_DIPLOMATICO,
            'CNV' => self::CERTIFICADO_NACIDO_VIVO,
            'NUIP' => self::NUMERO_UNICO_IDENTIFICACION_PERSONAL,
            'SC' => self::SALVOCONDUCTO,
            'PPT' => self::PERMISO_PROTECCION_TEMPORAL,
            'ONU' => self::PASAPORTE_ONU,
        };
    }

    public static function fromExternal(mixed $value, Eps $code): self
    {
        $value = strtoupper(trim($value));
        $mapping = [
            Eps::COMPENSAR->value => [
                1 => self::CEDULA_CIUDADANIA,
                'CC' => self::CEDULA_CIUDADANIA,
                3 => self::TARJETA_IDENTIDAD,
                4 => self::CEDULA_EXTRANJERIA,
                5 => self::PASAPORTE,
                6 => self::CARNET_DIPLOMATICO,
                7 => self::REGISTRO_CIVIL,
                8 => self::NUMERO_UNICO_IDENTIFICACION_PERSONAL,
                9 => self::CERTIFICADO_NACIDO_VIVO
            ]
        ];

        if (!isset($mapping[$code->value][$value])) {
            throw new InvalidArgumentException("Valor no válido para el código {$code->value}: $value");
        }

        return $mapping[$code->value][$value];
    }

    public function abbreviation(): string
    {
        return match ($this) {
            self::CEDULA_CIUDADANIA => 'CC',
            self::CEDULA_EXTRANJERIA => 'CE',
            self::TARJETA_IDENTIDAD => 'TI',
            self::PASAPORTE => 'PP',
            self::NIT => 'NIT',
            self::REGISTRO_CIVIL => 'RC',
            self::PERMISO_ESPECIAL_PERMANENCIA => 'PEP',
            self::CARNET_DIPLOMATICO => 'CD',
            self::CERTIFICADO_NACIDO_VIVO => 'CNV',
            self::NUMERO_UNICO_IDENTIFICACION_PERSONAL => 'NUIP',
            self::SALVOCONDUCTO => 'SC',
            self::PERMISO_PROTECCION_TEMPORAL => 'PPT',
            self::PASAPORTE_ONU => 'ONU'
        };
    }

    public function getAgeRange(): ?array
    {
        return match ($this) {
            self::TARJETA_IDENTIDAD => ['min' => 7, 'max' => 17],
            self::REGISTRO_CIVIL => ['min' => 0, 'max' => 6],
            default => null
        };
    }

    public function isValidForMinors(): bool
    {
        return match ($this) {
            self::TARJETA_IDENTIDAD,
            self::PASAPORTE,
            self::REGISTRO_CIVIL,
            self::PERMISO_ESPECIAL_PERMANENCIA,
            self::CERTIFICADO_NACIDO_VIVO,
            self::NUMERO_UNICO_IDENTIFICACION_PERSONAL,
            self::SALVOCONDUCTO,
            self::PERMISO_PROTECCION_TEMPORAL,
            self::PASAPORTE_ONU => true,
            default => false,
        };
    }

    public function getLengthRange(): array
    {
        return match ($this) {
            self::CEDULA_EXTRANJERIA,
            self::CEDULA_CIUDADANIA => ['min' => 6, 'max' => 10],
            self::NIT => ['min' => 8, 'max' => 15],
            default => ['min' => $this->getDefaultLength(), 'max' => $this->getDefaultLength()]
        };
    }

    public function getDefaultLength(): int
    {
        return match ($this) {
            self::CEDULA_CIUDADANIA,
            self::CEDULA_EXTRANJERIA => 6,
            self::TARJETA_IDENTIDAD,
            self::NUMERO_UNICO_IDENTIFICACION_PERSONAL,
            self::REGISTRO_CIVIL => 10,
            self::NIT,
            self::PASAPORTE_ONU,
            self::PASAPORTE => 9,
            self::PERMISO_ESPECIAL_PERMANENCIA,
            self::PERMISO_PROTECCION_TEMPORAL => 15,
            default => PHP_INT_MAX
        };
    }

    public function allowLetters(): bool
    {
        return match ($this) {
            self::PASAPORTE,
            self::PASAPORTE_ONU,
            self::REGISTRO_CIVIL,
            self::PERMISO_ESPECIAL_PERMANENCIA,
            self::CARNET_DIPLOMATICO,
            self::CERTIFICADO_NACIDO_VIVO,
            self::SALVOCONDUCTO,
            self::PERMISO_PROTECCION_TEMPORAL,
            self::CEDULA_EXTRANJERIA => true,
            default => false
        };
    }

    public function allowHyphen(): bool
    {
        return match ($this) {
            self::NIT => true,
            default => false
        };
    }
}
