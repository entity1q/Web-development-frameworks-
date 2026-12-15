<?php

namespace App\Repository;

use App\Entity\Exhibition;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Exhibition>
 */
class ExhibitionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Exhibition::class);
    }

    public function findByFilters(array $filters, int $page, int $itemsPerPage): array
    {
        $qb = $this->createQueryBuilder('e');

        if (isset($filters['id']) && $filters['id'] !== '') {
            $qb->andWhere('e.id = :id')
                ->setParameter('id', (int) $filters['id']);
        }
        if (isset($filters['title']) && $filters['title'] !== '') {
            $qb->andWhere('e.title LIKE :title')
                ->setParameter('title', '%' . $filters['title'] . '%');
        }
        if (isset($filters['description']) && $filters['description'] !== '') {
            $qb->andWhere('e.description LIKE :description')
                ->setParameter('description', '%' . $filters['description'] . '%');
        }
        if (isset($filters['start_date']) && $filters['start_date'] !== '') {
            $qb->andWhere('e.startDate = :start_date')
                ->setParameter('start_date', $filters['start_date']);
        }
        if (isset($filters['end_date']) && $filters['end_date'] !== '') {
            $qb->andWhere('e.endDate = :end_date')
                ->setParameter('end_date', $filters['end_date']);
        }
        if (isset($filters['hall_id']) && $filters['hall_id'] !== '') {
            $qb->andWhere('IDENTITY(e.hall) = :hall_id')
                ->setParameter('hall_id', (int) $filters['hall_id']);
        }

        $qb->orderBy('e.id', 'ASC')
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
