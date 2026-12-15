<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HallController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Hall::query();

        if ($request->filled('id')) {
            $query->where('id', (int) $request->query('id'));
        }
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->query('name') . '%');
        }
        if ($request->filled('floor')) {
            $query->where('floor', (int) $request->query('floor'));
        }
        if ($request->filled('capacity')) {
            $query->where('capacity', (int) $request->query('capacity'));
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
        $hall = Hall::find($id);

        if (!$hall) {
            return response()->json(['error' => 'Hall not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json(['data' => $hall], Response::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['name']) || !isset($data['floor'], $data['capacity'])) {
            return response()->json(['error' => 'Fields name, floor and capacity are required'], Response::HTTP_BAD_REQUEST);
        }

        $hall = Hall::create([
            'name' => $data['name'],
            'floor' => (int) $data['floor'],
            'capacity' => (int) $data['capacity'],
        ]);

        return response()->json(['data' => $hall], Response::HTTP_CREATED);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $hall = Hall::find($id);

        if (!$hall) {
            return response()->json(['error' => 'Hall not found'], Response::HTTP_NOT_FOUND);
        }

        $hall->update($request->only(['name', 'floor', 'capacity']));

        return response()->json(['data' => $hall], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $hall = Hall::find($id);

        if (!$hall) {
            return response()->json(['error' => 'Hall not found'], Response::HTTP_NOT_FOUND);
        }

        $hall->delete();

        return response()->json(['message' => 'Hall deleted', 'id' => $id], Response::HTTP_OK);
    }
}
