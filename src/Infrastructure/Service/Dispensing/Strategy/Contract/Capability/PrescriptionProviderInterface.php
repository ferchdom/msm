<?php

namespace App\Infrastructure\Service\Dispensing\Strategy\Contract\Capability;

interface PrescriptionProviderInterface
{
    public function getAuthorizedPrescriptions(array $criteria): array;

    public function authorizePrescription(array $payload): void;
}
