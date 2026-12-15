<?php

namespace App\Controller;

use App\Entity\Hall;
use App\Repository\HallRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/halls')]
class HallController extends AbstractController
{
    #[Route('', name: 'get_halls', methods: [Request::METHOD_GET])]
    public function getAll(HallRepository $hallRepository): JsonResponse
    {
        $halls = $hallRepository->findAll();
        $data = [];

        foreach ($halls as $hall) {
            $data[] = $this->formatHall($hall);
        }

        return new JsonResponse(['data' => $data], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'get_hall', methods: [Request::METHOD_GET])]
    public function getOne(int $id, HallRepository $hallRepository): JsonResponse
    {
        $hall = $hallRepository->find($id);

        if (!$hall) {
            return new JsonResponse(['error' => 'Hall not found'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse(['data' => $this->formatHall($hall)], Response::HTTP_OK);
    }

    #[Route('', name: 'create_hall', methods: [Request::METHOD_POST])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data) || empty($data['name']) || !isset($data['floor'], $data['capacity'])) {
            return new JsonResponse(['error' => 'Fields name, floor and capacity are required'], Response::HTTP_BAD_REQUEST);
        }

        $hall = new Hall();
        $hall->setName($data['name']);
        $hall->setFloor((int) $data['floor']);
        $hall->setCapacity((int) $data['capacity']);

        $em->persist($hall);
        $em->flush();

        return new JsonResponse(['data' => $this->formatHall($hall)], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'update_hall', methods: [Request::METHOD_PUT, Request::METHOD_PATCH])]
    public function update(int $id, Request $request, HallRepository $hallRepository, EntityManagerInterface $em): JsonResponse
    {
        $hall = $hallRepository->find($id);

        if (!$hall) {
            return new JsonResponse(['error' => 'Hall not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return new JsonResponse(['error' => 'Invalid JSON'], Response::HTTP_BAD_REQUEST);
        }

        if (isset($data['name'])) {
            $hall->setName($data['name']);
        }
        if (isset($data['floor'])) {
            $hall->setFloor((int) $data['floor']);
        }
        if (isset($data['capacity'])) {
            $hall->setCapacity((int) $data['capacity']);
        }

        $em->flush();

        return new JsonResponse(['data' => $this->formatHall($hall)], Response::HTTP_OK);
    }

    #[Route('/{id}', name: 'delete_hall', methods: [Request::METHOD_DELETE])]
    public function delete(int $id, HallRepository $hallRepository, EntityManagerInterface $em): JsonResponse
    {
        $hall = $hallRepository->find($id);

        if (!$hall) {
            return new JsonResponse(['error' => 'Hall not found'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($hall);
        $em->flush();

        return new JsonResponse(['message' => 'Hall deleted', 'id' => $id], Response::HTTP_OK);
    }

    private function formatHall(Hall $hall): array
    {
        return [
            'id' => $hall->getId(),
            'name' => $hall->getName(),
            'floor' => $hall->getFloor(),
            'capacity' => $hall->getCapacity(),
        ];
    }
}

