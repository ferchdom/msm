<?php

namespace App\Infrastructure\Eps\Compensar\Shared\Auth;

use App\Domain\Shared\Service\AuthenticationGatewayInterface;
use DateMalformedStringException;
use DateTimeImmutable;
use Psr\Cache\InvalidArgumentException;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\DecodingExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class CompensarAuthenticator implements AuthenticationGatewayInterface
{
    public function __construct(
        private HttpClientInterface   $client,
        private CompensarTokenStorage $tokenStorage,
        private array                 $config,
    ) { }

    /**
     * @return string
     * @throws ClientExceptionInterface
     * @throws DateMalformedStringException
     * @throws DecodingExceptionInterface
     * @throws InvalidArgumentException
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws TransportExceptionInterface
     */
    public function refreshToken(): string
    {
        $this->tokenStorage->clear();
        return $this->authenticate();
    }

    /**
     * @return string
     * @throws InvalidArgumentException
     * @throws TransportExceptionInterface
     * @throws ClientExceptionInterface
     * @throws RedirectionExceptionInterface
     * @throws ServerExceptionInterface
     * @throws DecodingExceptionInterface
     * @throws DateMalformedStringException
     */
    public function authenticate(): string
    {
        if ($this->tokenStorage->hasValidToken()) {
            return $this->tokenStorage->get();
        }

        $response = $this->client->request('POST', $this->config['token_url'], [
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'grant_type' => $this->config['grant_type'],
                'client_id' => $this->config['client_id'],
                'client_secret' => $this->config['client_secret'],
                'scope' => $this->config['scope'],
            ],
        ]);

        if ($response->getStatusCode() !== 200) {
            throw new BadCredentialsException($response->getContent(false));
        }

        ['access_token' => $token, 'token_type' => $tokenType, 'expires_in' => $expiresIn] = $response->toArray(false);

        $token = sprintf('%s %s', $tokenType, $token);

        $this->tokenStorage->save($token, new DateTimeImmutable($expiresIn));

        return $token;
    }

    /**
     * @return bool
     * @throws InvalidArgumentException
     */
    public function isTokenValid(): bool
    {
        return $this->tokenStorage->hasValidToken();
    }

    /**
     * @return string|null
     * @throws InvalidArgumentException
     */
    public function getToken(): ?string
    {
        return $this->tokenStorage->get();
    }
}
