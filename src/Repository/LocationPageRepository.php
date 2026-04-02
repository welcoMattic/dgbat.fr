<?php

namespace App\Repository;

use App\Entity\LocationPage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LocationPage>
 */
class LocationPageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LocationPage::class);
    }

    public function findByServiceAndCity(string $categorySlug, string $citySlug): ?LocationPage
    {
        return $this->createQueryBuilder('lp')
            ->join('lp.serviceCategory', 'sc')
            ->join('lp.city', 'c')
            ->andWhere('sc.slug = :categorySlug')
            ->andWhere('c.slug = :citySlug')
            ->setParameter('categorySlug', $categorySlug)
            ->setParameter('citySlug', $citySlug)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
