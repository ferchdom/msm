<?php

namespace App\Infrastructure\Symfony\EventListener;

use App\Application\Shared\Exception\RequestValidationException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;

#[AsEventListener(event: 'kernel.exception', method: 'onKernelException', priority: 10)]
class ApplicationExceptionSubscriber
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $locate = $exception->getFile();
        $message = $exception->getMessage();

        if ($exception instanceof RequestValidationException) {
            ['key' => $locate, 'value' => $message] = $exception->getConstraints()->first()->toArray();
        }

        $event->setResponse(
            new JsonResponse([
                'details' => [
                    'loc' => [$locate, $exception->getLine()],
                    'msg' => $message,
                    'type' => get_class($exception),
                    'trace' => $exception->getTraceAsString()
                ]
            ], Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    }
}
