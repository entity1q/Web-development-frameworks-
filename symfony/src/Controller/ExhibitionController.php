<?php

namespace App\Controller;

use App\Entity\Exhibition;
use App\Repository\ExhibitionRepository;
use App\Repository\HallRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exhibitions')]
class ExhibitionController extends AbstractController
{
    #[Route('', name: 'get_exhibitions', methods: [Request::METHOD_GET])]
    public function getAll(Request $request, ExhibitionRepository $exhibitionRepository): JsonResponse
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $itemsPerPage = max(1, min(100, (int) $request->query->get('itemsPerPage', 10)));

        $result = $exhibitionRepository->findByFilters($request->query->all(), $page, $itemsPerPage);
        $data = [];

        foreach ($result['items'] as $exhibition) {
            $data[] = $this->formatExhibition($exhibition);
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

    #[Route('/{id}', name: 'get_exhibition', methods: [Request::METHOD_GET])]
    public function getOne(int $id, ExhibitionRepository $exhibitionRepository): JsonResponse
    {
        $exhibition = $exhibitionRepository->find($id);

        if (!$exhibition) {
            return new JsonResponse(['error' => 'Exhibition not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $this->formatExhibition($exhibition)], Response::HTTP_OK);
    }

    #[Route('', name: 'create_exhibition', methods: [Request::METHOD_POST])]
    public function create(Request $request, HallRepository $hallRepository, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data) || empty($data['title']) || empty($data['start_date']) || empty($data['end_date']) || empty($data['hall_id'])) {
            return new JsonResponse(['error' => 'Fields title, start_date, end_date and hall_id are required'], Response::HTTP_BAD_REQUEST);
        }

        $hall = $hallRepository->find((int) $data['hall_id']);

        if (!$hall) {
            return new JsonResponse(['error' => 'Hall not found by id ' . $data['hall_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibition = new Exhibition();
        $exhibition->setTitle($data['title']);
        $exhibition->setDescription($data['description'] ?? null);
        $exhibition->setStartDate(new \DateTime($data['start_date']));
        $exhibition->setEndDate(new \DateTime($data['end_date']));
        $exhibition->setHall($hall);

        $em->persist($exhibition);
        $em->flush();

        return new JsonResponse(['data' => $this->formatExhibition($exhibition)], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'update_exhibition', methods: [Request::METHOD_PUT, Request::METHOD_PATCH])]
    public function update(
        int $id,
        Request $request,
        ExhibitionRepository $exhibitionRepository,
        HallRepository $hallRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $exhibition = $exhibitionRepository->find($id);

        if (!$exhibition) {
            return new JsonResponse(['error' => 'Exhibition not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['title'])) {
            $exhibition->setTitle($data['title']);
        }
        if (array_key_exists('description', $data)) {
            $exhibition->setDescription($data['description']);
        }
        if (isset($data['start_date'])) {
            $exhibition->setStartDate(new \DateTime($data['start_date']));
        }
        if (isset($data['end_date'])) {
            $exhibition->setEndDate(new \DateTime($data['end_date']));
        }
        if (isset($data['hall_id'])) {
            $hall = $hallRepository->find((int) $data['hall_id']);
            if (!$hall) {
                return new JsonResponse(['error' => 'Hall not found by id ' . $data['hall_id']], Response::HTTP_NOT_FOUND);
            }
            $exhibition->setHall($hall);
        }

        $em->flush();

        return new JsonResponse(['data' => $this->formatExhibition($exhibition)], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'delete_exhibition', methods: [Request::METHOD_DELETE])]
    public function delete(int $id, ExhibitionRepository $exhibitionRepository, EntityManagerInterface $em): JsonResponse
    {
        $exhibition = $exhibitionRepository->find($id);

        if (!$exhibition) {
            return new JsonResponse(['error' => 'Exhibition not found'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($exhibition);
        $em->flush();

        return new JsonResponse(['message' => 'Exhibition deleted', 'id' => $id], Response::HTTP_OK);
    }

    private function formatExhibition(Exhibition $exhibition): array
    {
        return [
            'id' => $exhibition->getId(),
            'title' => $exhibition->getTitle(),
            'description' => $exhibition->getDescription(),
            'start_date' => $exhibition->getStartDate()?->format('Y-m-d'),
            'end_date' => $exhibition->getEndDate()?->format('Y-m-d'),
            'hall_id' => $exhibition->getHall()?->getId(),
            'hall_name' => $exhibition->getHall()?->getName(),
        ];
    }
}

