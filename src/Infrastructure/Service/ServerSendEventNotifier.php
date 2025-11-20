<?php

namespace App\Infrastructure\Service;

use App\Event\PrescriptionCreatedEvent;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

final readonly class ServerSendEventNotifier
{
    public function __construct(
        private EventDispatcherInterface $eventDispatcher
    ) { }

    public function notify(string $eventType, array $data, int $prescriptionId): void
    {
        $event = new PrescriptionCreatedEvent($prescriptionId, $eventType, $data);
        $this->eventDispatcher->dispatch($event);
    }
}
