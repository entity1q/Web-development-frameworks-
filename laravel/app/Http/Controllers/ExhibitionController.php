<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Hall;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExhibitionController extends Controller
{
    public function index(): JsonResponse
    {
        $exhibitions = Exhibition::with('hall')->get();

        return response()->json(['data' => $exhibitions], Response::HTTP_OK);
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
