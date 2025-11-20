<?php

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Infrastructure\Persistence\Doctrine\Entity\ApiToken;
use DateMalformedStringException;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ApiToken>
 */
class ApiTokenRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ApiToken::class);
    }

    public function findValidTokenByHash(string $tokenHash): ?ApiToken
    {
        return $this->createQueryBuilder('t')
            ->where('t.token = :hash')
            ->andWhere('t.revokedAt IS NULL')
            ->andWhere('t.expiresAt IS NULL OR t.expiresAt > :now')
            ->setParameter('hash', $tokenHash)
            ->setParameter('now', new \DateTimeImmutable())
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function deleteExpiredTokens(): int
    {
        return $this->createQueryBuilder('t')
            ->delete()
            ->where('t.expiresAt IS NOT NULL')
            ->andWhere('t.expiresAt <= :now')
            ->setParameter('now', new DateTimeImmutable())
            ->getQuery()
            ->execute();
    }

    /**
     * @param int $days
     * @return int
     * @throws DateMalformedStringException
     */
    public function deleteOldRevokedTokens(int $days = 30): int
    {
        $date = (new DateTimeImmutable())->modify("-{$days} days");

        return $this->createQueryBuilder('t')
            ->delete()
            ->where('t.revokedAt IS NOT NULL')
            ->andWhere('t.revokedAt <= :date')
            ->setParameter('date', $date)
            ->getQuery()
            ->execute();
    }
}
