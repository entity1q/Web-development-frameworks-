<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Hall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExhibitionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Exhibition::with('hall');

        if ($request->filled('id')) {
            $query->where('id', (int) $request->query('id'));
        }
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->query('title') . '%');
        }
        if ($request->filled('description')) {
            $query->where('description', 'like', '%' . $request->query('description') . '%');
        }
        if ($request->filled('start_date')) {
            $query->whereDate('start_date', $request->query('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('end_date', $request->query('end_date'));
        }
        if ($request->filled('hall_id')) {
            $query->where('hall_id', (int) $request->query('hall_id'));
        }

        $page = max(1, (int) $request->query('page', 1));
        $itemsPerPage = max(1, min(100, (int) $request->query('itemsPerPage', 10)));

        $result = $query->orderBy('id')->paginate($itemsPerPage, ['*'], 'page', $page);

        return response()->json([
            'data' => $result->items(),
            'pagination' => [
                'page' => $result->currentPage(),
                'itemsPerPage' => $result->perPage(),
                'totalItems' => $result->total(),
                'totalPages' => $result->lastPage(),
            ],
        ], Response::HTTP_OK);
    }

    public function show(int $id): JsonResponse
    {
        $exhibition = Exhibition::with('hall')->find($id);

        if (!$exhibition) {
            return response()->json(['error' => 'Exhibition not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json(['data' => $exhibition], Response::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['title']) || empty($data['start_date']) || empty($data['end_date']) || empty($data['hall_id'])) {
            return response()->json(['error' => 'Fields title, start_date, end_date and hall_id are required'], Response::HTTP_BAD_REQUEST);
        }

        if (!Hall::find($data['hall_id'])) {
            return response()->json(['error' => 'Hall not found by id ' . $data['hall_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibition = Exhibition::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'hall_id' => (int) $data['hall_id'],
        ]);

        $exhibition->load('hall');

        return response()->json(['data' => $exhibition], Response::HTTP_CREATED);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $exhibition = Exhibition::find($id);

        if (!$exhibition) {
            return response()->json(['error' => 'Exhibition not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $request->only(['title', 'description', 'start_date', 'end_date', 'hall_id']);

        if (isset($data['hall_id']) && !Hall::find($data['hall_id'])) {
            return response()->json(['error' => 'Hall not found by id ' . $data['hall_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibition->update($data);
        $exhibition->load('hall');

        return response()->json(['data' => $exhibition], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $exhibition = Exhibition::find($id);

        if (!$exhibition) {
            return response()->json(['error' => 'Exhibition not found'], Response::HTTP_NOT_FOUND);
        }

        $exhibition->delete();

        return response()->json(['message' => 'Exhibition deleted', 'id' => $id], Response::HTTP_OK);
    }
}
