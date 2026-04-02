<?php

namespace App\Repository;

use App\Entity\MenuItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MenuItem>
 */
class MenuItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MenuItem::class);
    }

    /**
     * @return MenuItem[]
     */
    public function findRootItems(): array
    {
        return $this->createQueryBuilder('mi')
            ->andWhere('mi.parent IS NULL')
            ->orderBy('mi.sortOrder', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
