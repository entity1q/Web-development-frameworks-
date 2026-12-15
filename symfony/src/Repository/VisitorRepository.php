<?php

namespace App\Repository;

use App\Entity\Visitor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Visitor>
 */
class VisitorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Visitor::class);
    }

    public function findByFilters(array $filters, int $page, int $itemsPerPage): array
    {
        $qb = $this->createQueryBuilder('v');

        if (isset($filters['id']) && $filters['id'] !== '') {
            $qb->andWhere('v.id = :id')
                ->setParameter('id', (int) $filters['id']);
        }
        if (isset($filters['full_name']) && $filters['full_name'] !== '') {
            $qb->andWhere('v.fullName LIKE :full_name')
                ->setParameter('full_name', '%' . $filters['full_name'] . '%');
        }
        if (isset($filters['email']) && $filters['email'] !== '') {
            $qb->andWhere('v.email LIKE :email')
                ->setParameter('email', '%' . $filters['email'] . '%');
        }
        if (isset($filters['phone']) && $filters['phone'] !== '') {
            $qb->andWhere('v.phone LIKE :phone')
                ->setParameter('phone', '%' . $filters['phone'] . '%');
        }

        $qb->orderBy('v.id', 'ASC')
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
