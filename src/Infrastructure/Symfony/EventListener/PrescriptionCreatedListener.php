<?php

namespace App\Infrastructure\Symfony\EventListener;


use App\Event\PrescriptionCreatedEvent;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: PrescriptionCreatedEvent::class)]
class PrescriptionCreatedListener
{
    private const string CACHE_KEY = 'sse_events';

    private const int MAX_EVENTS = 100;

    public function __construct(
        private readonly CacheItemPoolInterface $cache
    )
    { }

    /**
     * @param PrescriptionCreatedEvent $event
     * @return void
     * @throws InvalidArgumentException
     */
    public function __invoke(PrescriptionCreatedEvent $event): void
    {
        $cacheItem = $this->cache->getItem(self::CACHE_KEY);

        $events = $cacheItem->isHit() ? $cacheItem->get() : [];

        $newEvent = [
            'id' => $event->getPrescriptionId(),
            'type' => $event->getType(),
            'data' => $event->getData(),
            'timestamp' => time()
        ];

        $events[] = $newEvent;

        if (count($events) > self::MAX_EVENTS) {
            $events = array_slice($events, -self::MAX_EVENTS);
        }

        $cacheItem->set($events);
        $cacheItem->expiresAfter(3600);
        $this->cache->save($cacheItem);
    }
}
