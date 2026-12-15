<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use App\Models\Exhibition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExhibitController extends Controller
{
    public function index(): JsonResponse
    {
        $exhibits = Exhibit::with('exhibition')->get();

        return response()->json(['data' => $exhibits], Response::HTTP_OK);
    }

    public function show(int $id): JsonResponse
    {
        $exhibit = Exhibit::with('exhibition')->find($id);

        if (!$exhibit) {
            return response()->json(['error' => 'Exhibit not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json(['data' => $exhibit], Response::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['name']) || empty($data['era']) || empty($data['exhibition_id'])) {
            return response()->json(['error' => 'Fields name, era and exhibition_id are required'], Response::HTTP_BAD_REQUEST);
        }

        if (!Exhibition::find($data['exhibition_id'])) {
            return response()->json(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibit = Exhibit::create([
            'name' => $data['name'],
            'era' => $data['era'],
            'author' => $data['author'] ?? null,
            'exhibition_id' => (int) $data['exhibition_id'],
        ]);

        $exhibit->load('exhibition');

        return response()->json(['data' => $exhibit], Response::HTTP_CREATED);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $exhibit = Exhibit::find($id);

        if (!$exhibit) {
            return response()->json(['error' => 'Exhibit not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $request->only(['name', 'era', 'author', 'exhibition_id']);

        if (isset($data['exhibition_id']) && !Exhibition::find($data['exhibition_id'])) {
            return response()->json(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
        }

        $exhibit->update($data);
        $exhibit->load('exhibition');

        return response()->json(['data' => $exhibit], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $exhibit = Exhibit::find($id);

        if (!$exhibit) {
            return response()->json(['error' => 'Exhibit not found'], Response::HTTP_NOT_FOUND);
        }

        $exhibit->delete();

        return response()->json(['message' => 'Exhibit deleted', 'id' => $id], Response::HTTP_OK);
    }
}
