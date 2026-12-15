<?php

namespace App\Controller;

use App\Entity\Visitor;
use App\Repository\VisitorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/visitors')]
class VisitorController extends AbstractController
{
    #[Route('', name: 'get_visitors', methods: [Request::METHOD_GET])]
    public function getAll(Request $request, VisitorRepository $visitorRepository): JsonResponse
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $itemsPerPage = max(1, min(100, (int) $request->query->get('itemsPerPage', 10)));

        $result = $visitorRepository->findByFilters($request->query->all(), $page, $itemsPerPage);
        $data = [];

        foreach ($result['items'] as $visitor) {
            $data[] = $this->formatVisitor($visitor);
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

    #[Route('/{id}', name: 'get_visitor', methods: [Request::METHOD_GET])]
    public function getOne(int $id, VisitorRepository $visitorRepository): JsonResponse
    {
        $visitor = $visitorRepository->find($id);

        if (!$visitor) {
            return new JsonResponse(['error' => 'Visitor not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $this->formatVisitor($visitor)], Response::HTTP_OK);
    }

    #[Route('', name: 'create_visitor', methods: [Request::METHOD_POST])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data) || empty($data['full_name']) || empty($data['email'])) {
            return new JsonResponse(['error' => 'Fields full_name and email are required'], Response::HTTP_BAD_REQUEST);
        }

        $visitor = new Visitor();
        $visitor->setFullName($data['full_name']);
        $visitor->setEmail($data['email']);
        $visitor->setPhone($data['phone'] ?? null);

        $em->persist($visitor);
        $em->flush();

        return new JsonResponse(['data' => $this->formatVisitor($visitor)], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'update_visitor', methods: [Request::METHOD_PUT, Request::METHOD_PATCH])]
    public function update(int $id, Request $request, VisitorRepository $visitorRepository, EntityManagerInterface $em): JsonResponse
    {
        $visitor = $visitorRepository->find($id);

        if (!$visitor) {
            return new JsonResponse(['error' => 'Visitor not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['full_name'])) {
            $visitor->setFullName($data['full_name']);
        }
        if (isset($data['email'])) {
            $visitor->setEmail($data['email']);
        }
        if (array_key_exists('phone', $data)) {
            $visitor->setPhone($data['phone']);
        }

        $em->flush();

        return new JsonResponse(['data' => $this->formatVisitor($visitor)], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'delete_visitor', methods: [Request::METHOD_DELETE])]
    public function delete(int $id, VisitorRepository $visitorRepository, EntityManagerInterface $em): JsonResponse
    {
        $visitor = $visitorRepository->find($id);

        if (!$visitor) {
            return new JsonResponse(['error' => 'Visitor not found'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($visitor);
        $em->flush();

        return new JsonResponse(['message' => 'Visitor deleted', 'id' => $id], Response::HTTP_OK);
    }

    private function formatVisitor(Visitor $visitor): array
    {
        return [
            'id' => $visitor->getId(),
            'full_name' => $visitor->getFullName(),
            'email' => $visitor->getEmail(),
            'phone' => $visitor->getPhone(),
        ];
    }
}

