<?php

namespace App\Repository;

use App\Entity\PageBlock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PageBlock>
 *
 * @method PageBlock|null find($id, $lockMode = null, $lockVersion = null)
 * @method PageBlock|null findOneBy(array $criteria, array $orderBy = null)
 * @method PageBlock[]    findAll()
 * @method PageBlock[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PageBlockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PageBlock::class);
    }

    public function findByPageAndType($page, string $type): array
    {
        return $this->createQueryBuilder('pb')
            ->andWhere('pb.page = :page')
            ->andWhere('pb.blockType = :type')
            ->setParameter('page', $page)
            ->setParameter('type', $type)
            ->orderBy('pb.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findVisibleByPage($page): array
    {
        return $this->createQueryBuilder('pb')
            ->andWhere('pb.page = :page')
            ->andWhere('pb.isVisible = :visible')
            ->setParameter('page', $page)
            ->setParameter('visible', true)
            ->orderBy('pb.position', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getMaxPosition($page): ?int
    {
        $result = $this->createQueryBuilder('pb')
            ->select('MAX(pb.position) as max_position')
            ->andWhere('pb.page = :page')
            ->setParameter('page', $page)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: 0;
    }
}
