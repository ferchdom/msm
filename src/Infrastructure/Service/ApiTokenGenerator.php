<?php

namespace App\Infrastructure\Service;

use App\Infrastructure\Persistence\Doctrine\Entity\ApiToken;
use App\Infrastructure\Persistence\Doctrine\Entity\User;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;

readonly class ApiTokenGenerator
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    )
    {
    }

    public function generateTokenWithExpiry(
        User    $user,
        int     $daysValid = 90,
        ?string $description = null
    ): array
    {
        $expiresAt = (new DateTimeImmutable())->modify("+{$daysValid} days");
        return $this->generateToken($user, $description, $expiresAt);
    }

    public function generateToken(
        User               $user,
        ?string            $description = null,
        ?DateTimeImmutable $expiresAt = null
    ): array
    {
        $plainToken = Uuid::v4()->toRfc4122();

        $apiToken = new ApiToken();
        $apiToken->setUser($user);

        $apiToken->setTokenPrefix(substr($plainToken, 0, 8));

        $apiToken->setToken(
            hash('sha256', $plainToken)
        );

        $apiToken->setDescription($description);
        $apiToken->setExpiresAt($expiresAt);

        $this->entityManager->persist($apiToken);
        $this->entityManager->flush();

        return ['token' => $plainToken, 'entity' => $apiToken,];
    }

    public function generatePermanentToken(
        User    $user,
        ?string $description = null
    ): array
    {
        return $this->generateToken($user, $description);
    }
}
