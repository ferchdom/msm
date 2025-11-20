<?php

namespace App\Infrastructure\Security;

use App\Infrastructure\Persistence\Doctrine\Repository\ApiTokenRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use SensitiveParameter;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\AccessToken\AccessTokenHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;

readonly class ApiTokenHandler implements AccessTokenHandlerInterface
{
    public function __construct(
        private ApiTokenRepository     $tokenRepository,
        private EntityManagerInterface $entityManager,
    ) { }

    public function getUserBadgeFrom(#[SensitiveParameter] string $accessToken): UserBadge
    {
        $token = $this->tokenRepository->findValidTokenByHash(
            hash('sha256', $accessToken)
        );

        if (is_null($token)) {
            throw new BadCredentialsException('Invalid, expired, or revoked token.');
        }

        $token->setLastUsedAt(new DateTimeImmutable());
        $this->entityManager->flush();

        return new UserBadge($token->getUser()->getUserIdentifier());
    }
}

