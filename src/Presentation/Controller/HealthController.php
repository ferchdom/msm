<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use DateTimeImmutable;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HealthController extends AbstractController
{
    #[Route('/health', name: 'health', methods: ['GET'])]
    #[OA\Get(
        path: '/health',
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: "Successful Response",
                content: new OA\MediaType(
                    mediaType: 'application/json',
                    example: ['status' => 'healthy', 'timestamp' => '2024-01-01T00:00:00+00:00']
                )
            )
        ]
    )]
    public function health(): JsonResponse
    {
        return $this->json([
            'status' => 'healthy',
            'timestamp' => (new DateTimeImmutable())->format('c'),
        ]);
    }
}
