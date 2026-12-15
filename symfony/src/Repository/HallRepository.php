<?php

namespace App\Repository;

use App\Entity\Hall;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Hall>
 */
class HallRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Hall::class);
    }

    public function findByFilters(array $filters, int $page, int $itemsPerPage): array
    {
        $qb = $this->createQueryBuilder('h');

        if (isset($filters['id']) && $filters['id'] !== '') {
            $qb->andWhere('h.id = :id')
                ->setParameter('id', (int) $filters['id']);
        }
        if (isset($filters['name']) && $filters['name'] !== '') {
            $qb->andWhere('h.name LIKE :name')
                ->setParameter('name', '%' . $filters['name'] . '%');
        }
        if (isset($filters['floor']) && $filters['floor'] !== '') {
            $qb->andWhere('h.floor = :floor')
                ->setParameter('floor', (int) $filters['floor']);
        }
        if (isset($filters['capacity']) && $filters['capacity'] !== '') {
            $qb->andWhere('h.capacity = :capacity')
                ->setParameter('capacity', (int) $filters['capacity']);
        }

        $qb->orderBy('h.id', 'ASC')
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
