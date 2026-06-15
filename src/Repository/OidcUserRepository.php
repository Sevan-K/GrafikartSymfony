<?php

namespace App\Repository;

use App\Entity\OidcUser;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<OidcUser>
 */
class OidcUserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, OidcUser::class);
    }

    // public function findUserByEmail(string $email): ?OidcUser
    // {
    //     return $this->createQueryBuilder('u')
    //         ->where('u.email = :identifier')
    //         ->setParameter('identifier', $email)
    //         ->setMaxResults(1)
    //         ->getQuery()
    //         ->getOneOrNullResult();
    // }
}
