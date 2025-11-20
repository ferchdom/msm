<?php

namespace App\Infrastructure\Symfony\EventListener;

use App\Event\ProviderRequestEvent;
use App\Infrastructure\Persistence\Doctrine\Entity\ProviderAudit;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

final readonly class ProviderRequestListener
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) { }

    #[AsEventListener(event: ProviderRequestEvent::PROVIDER_AUTHENTICATION_STARTED)]
    public function onAuthenticationStarted(ProviderRequestEvent $event): void
    {
        $this->create($event);
    }

    #[AsEventListener(event: ProviderRequestEvent::PROVIDER_AUTHENTICATION_COMPLETED)]
    public function onAuthenticationCompleted(ProviderRequestEvent $event): void
    {
        $this->update($event, 'completed');
    }

    #[AsEventListener(event: ProviderRequestEvent::PROVIDER_AUTHENTICATION_FAILED)]
    public function onAuthenticationFailed(ProviderRequestEvent $event): void
    {
        $this->update($event, 'failed');
    }

    #[AsEventListener(event: ProviderRequestEvent::PROVIDER_REQUEST_STARTED)]
    public function onRequestStarted(ProviderRequestEvent $event): void
    {
        $this->create($event);
    }

    #[AsEventListener(event: ProviderRequestEvent::PROVIDER_REQUEST_COMPLETED)]
    public function onRequestCompleted(ProviderRequestEvent $event): void
    {
        $this->update($event, 'completed');
    }

    #[AsEventListener(event: ProviderRequestEvent::PROVIDER_REQUEST_FAILED)]
    public function onRequestFailed(ProviderRequestEvent $event): void
    {
        $this->update($event, 'failed');
    }

    private function create(ProviderRequestEvent $event): void
    {
        $audit = new ProviderAudit();
        $audit->setProvider($event->provider);
        $audit->setOperation($event->operation);
        $audit->setRequest($event->requestData);
        $audit->setStatus('started');
        $audit->setTraceId($event->traceId);

        $this->entityManager->persist($audit);
        $this->entityManager->flush();
    }

    private function update(ProviderRequestEvent $event, string $status): void
    {
        $audit = $this->entityManager->getRepository(ProviderAudit::class)->findOneBy(['traceId' => $event->traceId]);

        if (!$audit) return;

        $audit->setResponse($event->responseData);
        $audit->setHttpCodeStatus($event->httpStatusCode);
        $audit->setError($event->error);
        $audit->setStatus($status);
        $audit->setCompletedAt(new \DateTimeImmutable());

        $this->entityManager->flush();
    }
}
