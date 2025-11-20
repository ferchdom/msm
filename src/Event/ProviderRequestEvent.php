<?php

namespace App\Event;

final readonly class ProviderRequestEvent
{
    public const string PROVIDER_AUTHENTICATION_STARTED = 'provider.authentication.started';

    public const string PROVIDER_AUTHENTICATION_COMPLETED = 'provider.authentication.completed';

    public const string PROVIDER_AUTHENTICATION_FAILED = 'provider.authentication.failed';

    public const string PROVIDER_REQUEST_STARTED = 'provider.request.started';

    public const string PROVIDER_REQUEST_COMPLETED = 'provider.request.completed';

    public const string PROVIDER_REQUEST_FAILED = 'provider.request.failed';

    public function __construct(
        public string $provider,
        public string $operation,
        public array $requestData,
        public ?string $traceId = null,
        public ?array $responseData = null,
        public ?int $httpStatusCode = null,
        public ?string $error = null,
    ) { }
}
