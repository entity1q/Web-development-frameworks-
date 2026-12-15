<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VisitorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Visitor::query();

        if ($request->filled('id')) {
            $query->where('id', (int) $request->query('id'));
        }
        if ($request->filled('full_name')) {
            $query->where('full_name', 'like', '%' . $request->query('full_name') . '%');
        }
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->query('email') . '%');
        }
        if ($request->filled('phone')) {
            $query->where('phone', 'like', '%' . $request->query('phone') . '%');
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
        $visitor = Visitor::find($id);

        if (!$visitor) {
            return response()->json(['error' => 'Visitor not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json(['data' => $visitor], Response::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['full_name']) || empty($data['email'])) {
            return response()->json(['error' => 'Fields full_name and email are required'], Response::HTTP_BAD_REQUEST);
        }

        $visitor = Visitor::create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ]);

        return response()->json(['data' => $visitor], Response::HTTP_CREATED);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $visitor = Visitor::find($id);

        if (!$visitor) {
            return response()->json(['error' => 'Visitor not found'], Response::HTTP_NOT_FOUND);
        }

        $visitor->update($request->only(['full_name', 'email', 'phone']));

        return response()->json(['data' => $visitor], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $visitor = Visitor::find($id);

        if (!$visitor) {
            return response()->json(['error' => 'Visitor not found'], Response::HTTP_NOT_FOUND);
        }

        $visitor->delete();

        return response()->json(['message' => 'Visitor deleted', 'id' => $id], Response::HTTP_OK);
    }
}
