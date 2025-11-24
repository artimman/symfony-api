<?php

namespace App\Repository;

use App\Entity\RefreshToken;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Gesdinet\JWTRefreshTokenBundle\Doctrine\RefreshTokenRepositoryInterface;

/**
 * @extends ServiceEntityRepository<RefreshToken>
 *
 * @implements RefreshTokenRepositoryInterface<RefreshToken>
 */
class RefreshTokenRepository extends ServiceEntityRepository implements RefreshTokenRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RefreshToken::class);
    }

    public function findInvalid($datetime = null)
    {
        $qb = $this->createQueryBuilder('r');
        $qb->where('r.valid <= :now')
            ->setParameter('now', $datetime ?? new \DateTime());

        return $qb->getQuery()->getResult();
    }

    public function removeAllForUsername(string $username): void
    {
        $this->createQueryBuilder('r')
            ->delete()
            ->where('r.username = :username')
            ->setParameter('username', $username)
            ->getQuery()
            ->execute();
    }
}
