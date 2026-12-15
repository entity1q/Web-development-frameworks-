<?php

namespace App\Repository;

use App\Entity\Ticket;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Ticket>
 */
class TicketRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ticket::class);
    }

    public function findByFilters(array $filters, int $page, int $itemsPerPage): array
    {
        $qb = $this->createQueryBuilder('t');

        if (isset($filters['id']) && $filters['id'] !== '') {
            $qb->andWhere('t.id = :id')
                ->setParameter('id', (int) $filters['id']);
        }
        if (isset($filters['visitor_id']) && $filters['visitor_id'] !== '') {
            $qb->andWhere('IDENTITY(t.visitor) = :visitor_id')
                ->setParameter('visitor_id', (int) $filters['visitor_id']);
        }
        if (isset($filters['exhibition_id']) && $filters['exhibition_id'] !== '') {
            $qb->andWhere('IDENTITY(t.exhibition) = :exhibition_id')
                ->setParameter('exhibition_id', (int) $filters['exhibition_id']);
        }
        if (isset($filters['price']) && $filters['price'] !== '') {
            $qb->andWhere('t.price = :price')
                ->setParameter('price', $filters['price']);
        }
        if (isset($filters['visit_date']) && $filters['visit_date'] !== '') {
            $qb->andWhere('t.visitDate = :visit_date')
                ->setParameter('visit_date', $filters['visit_date']);
        }
        if (isset($filters['status']) && $filters['status'] !== '') {
            $qb->andWhere('t.status = :status')
                ->setParameter('status', $filters['status']);
        }

        $qb->orderBy('t.id', 'ASC')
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
