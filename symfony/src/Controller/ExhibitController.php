<?php

namespace App\Controller;

use App\Entity\Exhibit;
use App\Repository\ExhibitionRepository;
use App\Repository\ExhibitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/exhibits')]
class ExhibitController extends AbstractController
{
    #[Route('', name: 'get_exhibits', methods: [Request::METHOD_GET])]
    public function getAll(Request $request, ExhibitRepository $exhibitRepository): JsonResponse
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $itemsPerPage = max(1, min(100, (int) $request->query->get('itemsPerPage', 10)));

        $result = $exhibitRepository->findByFilters($request->query->all(), $page, $itemsPerPage);
        $data = [];

        foreach ($result['items'] as $exhibit) {
            $data[] = $this->formatExhibit($exhibit);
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

    #[Route('/{id}', name: 'get_exhibit', methods: [Request::METHOD_GET])]
    public function getOne(int $id, ExhibitRepository $exhibitRepository): JsonResponse
    {
        $exhibit = $exhibitRepository->find($id);

        if (!$exhibit) {
            return new JsonResponse(['error' => 'Exhibit not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $this->formatExhibit($exhibit)], Response::HTTP_OK);
    }

    #[Route('', name: 'create_exhibit', methods: [Request::METHOD_POST])]
    public function create(Request $request, ExhibitionRepository $exhibitionRepository, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data) || empty($data['name']) || empty($data['era']) || empty($data['exhibition_id'])) {
            return new JsonResponse(['error' => 'Fields name, era and exhibition_id are required'], Response::HTTP_BAD_REQUEST);
        }

        $exhibition = $exhibitionRepository->find((int) $data['exhibition_id']);

        if (!$exhibition) {
            return new JsonResponse(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibit = new Exhibit();
        $exhibit->setName($data['name']);
        $exhibit->setEra($data['era']);
        $exhibit->setAuthor($data['author'] ?? null);
        $exhibit->setExhibition($exhibition);

        $em->persist($exhibit);
        $em->flush();

        return new JsonResponse(['data' => $this->formatExhibit($exhibit)], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'update_exhibit', methods: [Request::METHOD_PUT, Request::METHOD_PATCH])]
    public function update(
        int $id,
        Request $request,
        ExhibitRepository $exhibitRepository,
        ExhibitionRepository $exhibitionRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $exhibit = $exhibitRepository->find($id);

        if (!$exhibit) {
            return new JsonResponse(['error' => 'Exhibit not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['name'])) {
            $exhibit->setName($data['name']);
        }
        if (isset($data['era'])) {
            $exhibit->setEra($data['era']);
        }
        if (array_key_exists('author', $data)) {
            $exhibit->setAuthor($data['author']);
        }
        if (isset($data['exhibition_id'])) {
            $exhibition = $exhibitionRepository->find((int) $data['exhibition_id']);
            if (!$exhibition) {
                return new JsonResponse(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
            }
            $exhibit->setExhibition($exhibition);
        }

        $em->flush();

        return new JsonResponse(['data' => $this->formatExhibit($exhibit)], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'delete_exhibit', methods: [Request::METHOD_DELETE])]
    public function delete(int $id, ExhibitRepository $exhibitRepository, EntityManagerInterface $em): JsonResponse
    {
        $exhibit = $exhibitRepository->find($id);

        if (!$exhibit) {
            return new JsonResponse(['error' => 'Exhibit not found'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($exhibit);
        $em->flush();

        return new JsonResponse(['message' => 'Exhibit deleted', 'id' => $id], Response::HTTP_OK);
    }

    private function formatExhibit(Exhibit $exhibit): array
    {
        return [
            'id' => $exhibit->getId(),
            'name' => $exhibit->getName(),
            'era' => $exhibit->getEra(),
            'author' => $exhibit->getAuthor(),
            'exhibition_id' => $exhibit->getExhibition()?->getId(),
            'exhibition_title' => $exhibit->getExhibition()?->getTitle(),
        ];
    }
}

