<?php

namespace App\Repository;

use App\Entity\PageVersion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PageVersion>
 *
 * @method PageVersion|null find($id, $lockMode = null, $lockVersion = null)
 * @method PageVersion|null findOneBy(array $criteria, array $orderBy = null)
 * @method PageVersion[]    findAll()
 * @method PageVersion[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PageVersionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PageVersion::class);
    }

    public function findByPageOrdered($page): array
    {
        return $this->createQueryBuilder('pv')
            ->andWhere('pv.page = :page')
            ->setParameter('page', $page)
            ->orderBy('pv.version', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findLatestVersion($page): ?PageVersion
    {
        return $this->createQueryBuilder('pv')
            ->andWhere('pv.page = :page')
            ->setParameter('page', $page)
            ->orderBy('pv.version', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByPageAndVersion($page, int $version): ?PageVersion
    {
        return $this->createQueryBuilder('pv')
            ->andWhere('pv.page = :page')
            ->andWhere('pv.version = :version')
            ->setParameter('page', $page)
            ->setParameter('version', $version)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
