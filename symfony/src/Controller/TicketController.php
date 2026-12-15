<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Repository\ExhibitionRepository;
use App\Repository\TicketRepository;
use App\Repository\VisitorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/tickets')]
class TicketController extends AbstractController
{
    #[Route('', name: 'get_tickets', methods: [Request::METHOD_GET])]
    public function getAll(Request $request, TicketRepository $ticketRepository): JsonResponse
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $itemsPerPage = max(1, min(100, (int) $request->query->get('itemsPerPage', 10)));

        $result = $ticketRepository->findByFilters($request->query->all(), $page, $itemsPerPage);
        $data = [];

        foreach ($result['items'] as $ticket) {
            $data[] = $this->formatTicket($ticket);
        }

        return new JsonResponse([
            'data' => $data,
            'pagination' => [
                'page' => $page,
                'itemsPerPage' => $itemsPerPage,
                'totalItems' => $result['totalItems'],
                'totalPages' => $result['totalPages'],
            ],
        ], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'get_ticket', methods: [Request::METHOD_GET])]
    public function getOne(int $id, TicketRepository $ticketRepository): JsonResponse
    {
        $ticket = $ticketRepository->find($id);

        if (!$ticket) {
            return new JsonResponse(['error' => 'Ticket not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $this->formatTicket($ticket)], Response::HTTP_OK);
    }

    #[Route('', name: 'create_ticket', methods: [Request::METHOD_POST])]
    public function create(
        Request $request,
        VisitorRepository $visitorRepository,
        ExhibitionRepository $exhibitionRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data) || empty($data['visitor_id']) || empty($data['exhibition_id']) || !isset($data['price']) || empty($data['visit_date'])) {
            return new JsonResponse(['error' => 'Fields visitor_id, exhibition_id, price and visit_date are required'], Response::HTTP_BAD_REQUEST);
        }

        $visitor = $visitorRepository->find((int) $data['visitor_id']);
        if (!$visitor) {
            return new JsonResponse(['error' => 'Visitor not found by id ' . $data['visitor_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibition = $exhibitionRepository->find((int) $data['exhibition_id']);
        if (!$exhibition) {
            return new JsonResponse(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
        }

        $ticket = new Ticket();
        $ticket->setVisitor($visitor);
        $ticket->setExhibition($exhibition);
        $ticket->setPrice((string) $data['price']);
        $ticket->setVisitDate(new \DateTime($data['visit_date']));
        $ticket->setStatus($data['status'] ?? 'active');

        $em->persist($ticket);
        $em->flush();

        return new JsonResponse(['data' => $this->formatTicket($ticket)], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'update_ticket', methods: [Request::METHOD_PUT, Request::METHOD_PATCH])]
    public function update(
        int $id,
        Request $request,
        TicketRepository $ticketRepository,
        VisitorRepository $visitorRepository,
        ExhibitionRepository $exhibitionRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $ticket = $ticketRepository->find($id);

        if (!$ticket) {
            return new JsonResponse(['error' => 'Ticket not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['visitor_id'])) {
            $visitor = $visitorRepository->find((int) $data['visitor_id']);
            if (!$visitor) {
                return new JsonResponse(['error' => 'Visitor not found by id ' . $data['visitor_id']], Response::HTTP_NOT_FOUND);
            }
            $ticket->setVisitor($visitor);
        }
        if (isset($data['exhibition_id'])) {
            $exhibition = $exhibitionRepository->find((int) $data['exhibition_id']);
            if (!$exhibition) {
                return new JsonResponse(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
            }
            $ticket->setExhibition($exhibition);
        }
        if (isset($data['price'])) {
            $ticket->setPrice((string) $data['price']);
        }
        if (isset($data['visit_date'])) {
            $ticket->setVisitDate(new \DateTime($data['visit_date']));
        }
        if (isset($data['status'])) {
            $ticket->setStatus($data['status']);
        }

        $em->flush();

        return new JsonResponse(['data' => $this->formatTicket($ticket)], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'delete_ticket', methods: [Request::METHOD_DELETE])]
    public function delete(int $id, TicketRepository $ticketRepository, EntityManagerInterface $em): JsonResponse
    {
        $ticket = $ticketRepository->find($id);

        if (!$ticket) {
            return new JsonResponse(['error' => 'Ticket not found'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($ticket);
        $em->flush();

        return new JsonResponse(['message' => 'Ticket deleted', 'id' => $id], Response::HTTP_OK);
    }

    private function formatTicket(Ticket $ticket): array
    {
        return [
            'id' => $ticket->getId(),
            'visitor_id' => $ticket->getVisitor()?->getId(),
            'visitor_name' => $ticket->getVisitor()?->getFullName(),
            'exhibition_id' => $ticket->getExhibition()?->getId(),
            'exhibition_title' => $ticket->getExhibition()?->getTitle(),
            'price' => $ticket->getPrice(),
            'visit_date' => $ticket->getVisitDate()?->format('Y-m-d'),
            'status' => $ticket->getStatus(),
        ];
    }
}

