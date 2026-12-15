<?php

namespace App\Repository;

use App\Entity\Exhibit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Exhibit>
 */
class ExhibitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exhibit::class);
    }

    public function findByFilters(array $filters, int $page, int $itemsPerPage): array
    {
        $qb = $this->createQueryBuilder('ex');

        if (isset($filters['id']) && $filters['id'] !== '') {
            $qb->andWhere('ex.id = :id')
                ->setParameter('id', (int) $filters['id']);
        }
        if (isset($filters['name']) && $filters['name'] !== '') {
            $qb->andWhere('ex.name LIKE :name')
                ->setParameter('name', '%' . $filters['name'] . '%');
        }
        if (isset($filters['era']) && $filters['era'] !== '') {
            $qb->andWhere('ex.era LIKE :era')
                ->setParameter('era', '%' . $filters['era'] . '%');
        }
        if (isset($filters['author']) && $filters['author'] !== '') {
            $qb->andWhere('ex.author LIKE :author')
                ->setParameter('author', '%' . $filters['author'] . '%');
        }
        if (isset($filters['exhibition_id']) && $filters['exhibition_id'] !== '') {
            $qb->andWhere('IDENTITY(ex.exhibition) = :exhibition_id')
                ->setParameter('exhibition_id', (int) $filters['exhibition_id']);
        }

        $qb->orderBy('ex.id', 'ASC')
            ->setFirstResult(($page - 1) * $itemsPerPage)
            ->setMaxResults($itemsPerPage);

        $paginator = new Paginator($qb);
        $totalItems = count($paginator);

        return [
            'items' => iterator_to_array($paginator),
            'totalItems' => $totalItems,
            'totalPages' => (int) ceil($totalItems / $itemsPerPage),
        ];
    }
}
