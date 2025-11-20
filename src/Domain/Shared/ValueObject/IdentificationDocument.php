<?php

namespace App\Domain\Shared\ValueObject;

use App\Domain\Affiliate\Exception\CheckDigitMismatchException;
use App\Domain\Affiliate\Exception\DocumentNumberLengthExceededException;
use App\Domain\Affiliate\Exception\DocumentTypeFormatException;
use App\Domain\Affiliate\Exception\EmptyDocumentNumberException;

class IdentificationDocument
{
    private DocumentType $type;

    private string $number;

    public function __construct(int|DocumentType $type, string $number)
    {
        $this->type = $type instanceof DocumentType ? $type : DocumentType::from($type);
        $this->number = $this->normalize($number);

        $this->validate();
    }

    private function normalize(string $number): string
    {
        return preg_replace('/[^A-Z0-9\-]/', '', trim(strtoupper($number)));
    }

    private function validate(): void
    {
        $this->ensureIsNotEmpty();
        $this->ensureLengthIsValid();
        $this->ensureFormatIsValid();

        if ($this->type === DocumentType::NIT) {
            $this->ensureIsValidNit();
        }
    }

    private function ensureIsNotEmpty(): void
    {
        if (empty($this->number)) {
            throw new EmptyDocumentNumberException();
        }
    }

    private function ensureLengthIsValid(): void
    {
        $range = $this->type->getLengthRange();
        $length = strlen($this->number);

        if ($length < $range['min'] || $length > $range['max']) {
            throw new DocumentNumberLengthExceededException($range['min'], $range['max']);
        }
    }

    private function ensureFormatIsValid(): void
    {
        if (!$this->type->allowLetters() && preg_match('/[A-Z]/', $this->number)) {
            throw new DocumentTypeFormatException('El documento no cumple con el formato válido, no puede contener letras.');
        }

        if (!$this->type->allowHyphen() && str_contains($this->number, '-')) {
            throw new DocumentTypeFormatException('El documento no cumple con el formato válido, no puede contener guiones.');
        }
    }

    private function ensureIsValidNit(): void
    {
        [$base, $check] = explode('-', $this->number);

        $weights = [3, 7, 13, 17, 19, 23, 29, 37, 41, 43, 47, 53, 59, 67, 71];
        $digits = array_reverse(str_split($base));
        $sum = 0;

        foreach ($digits as $index => $digit) {
            $sum += ((int)$digit) * ($weights[$index] ?? 0);
        }

        $remainder = $sum % 11;

        $expected = ($remainder > 1) ? 11 - $remainder : $remainder;

        if ($expected !== (int)$check) {
            throw new CheckDigitMismatchException();
        }
    }

    public function equals(self $other): bool
    {
        return $this->type === $other->type && $this->number === $other->number;
    }

    public function __toString(): string
    {
        return sprintf('%s %s', $this->type->value, $this->number);
    }

    public function getType(): DocumentType
    {
        return $this->type;
    }

    public function getNumber(): string
    {
        return $this->number;
    }
}
