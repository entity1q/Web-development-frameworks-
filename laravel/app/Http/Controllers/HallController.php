<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HallController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Hall::all()], Response::HTTP_OK);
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
