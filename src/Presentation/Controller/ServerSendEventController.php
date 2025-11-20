<?php

namespace App\Presentation\Controller;

use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ServerSendEventController extends AbstractController
{
    private const string CACHE_KEY = 'sse_events';
    private const int CHECK_INTERVAL = 1;

    public function __construct(
        private readonly CacheItemPoolInterface $cache
    ) {
    }

    #[Route('/sse', name: 'sse', methods: ['OPTIONS', 'GET'])]
    #[IsGranted('ROLE_USER')]
    public function __invoke(Request $request): Response
    {
        if ($request->getMethod() === 'OPTIONS') {
            return $this->handleOptionsRequest();
        }

        return $this->handleSseRequest($request);
    }

    private function handleOptionsRequest(): Response
    {
        $response = new Response();

        $response->headers->set('Access-Control-Allow-Origin', 'http://localhost');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Allow-Headers', 'Authorization, Accept, Content-Type, Cache-Control, Last-Event-ID');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, OPTIONS');
        $response->headers->set('Access-Control-Max-Age', '3600');

        return $response;
    }

    private function handleSseRequest(Request $request): StreamedResponse
    {
        $response = new StreamedResponse();

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no');

        // Headers CORS para la respuesta SSE
        $response->headers->set('Access-Control-Allow-Origin', 'http://localhost');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Expose-Headers', 'Content-Type, Authorization');

        $response->setCallback(function () use ($request) {
            if (ob_get_level() == 0) {
                ob_start();
            }

            header('Access-Control-Allow-Origin: http://localhost');
            header('Access-Control-Allow-Credentials: true');

            echo "event: connected\n";
            echo "data: " . json_encode(['status' => 'connected', 'timestamp' => time()]) . "\n\n";
            ob_flush();
            flush();

            $lastEventId = (int) ($request->headers->get('Last-Event-ID') ?? 0);

            while (true) {
                if (connection_aborted()) {
                    break;
                }

                try {
                    $events = $this->getPendingEvents($lastEventId);

                    foreach ($events as $event) {
                        echo "id: {$event['id']}\n";
                        echo "event: {$event['type']}\n";
                        echo "data: " . json_encode($event['data']) . "\n\n";

                        ob_flush();
                        flush();

                        $lastEventId = $event['id'];
                    }

                    if (empty($events)) {
                        // Heartbeat para mantener la conexión activa
                        echo ": heartbeat\n\n";
                        ob_flush();
                        flush();
                    }

                    sleep(self::CHECK_INTERVAL);

                } catch (\Exception $e) {
                    echo "event: error\n";
                    echo "data: " . json_encode(['message' => 'Error retrieving events']) . "\n\n";
                    ob_flush();
                    flush();
                    sleep(self::CHECK_INTERVAL);
                }
            }
        });

        return $response;
    }

    /**
     * @param int $lastEventId
     * @return array
     * @throws InvalidArgumentException
     */
    private function getPendingEvents(int $lastEventId): array
    {
        $cacheItem = $this->cache->getItem(self::CACHE_KEY);

        if (!$cacheItem->isHit()) {
            return [];
        }

        $allEvents = $cacheItem->get();

        $pendingEvents = array_filter($allEvents, fn($event) => $event['id'] > $lastEventId);
        usort($pendingEvents, fn($a, $b) => $a['id'] <=> $b['id']);

        return $pendingEvents;
    }
}
