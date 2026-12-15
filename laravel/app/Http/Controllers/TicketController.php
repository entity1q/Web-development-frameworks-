<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Ticket;
use App\Models\Visitor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TicketController extends Controller
{
    public function index(): JsonResponse
    {
        $tickets = Ticket::with(['visitor', 'exhibition'])->get();

        return response()->json(['data' => $tickets], Response::HTTP_OK);
    }

    public function show(int $id): JsonResponse
    {
        $ticket = Ticket::with(['visitor', 'exhibition'])->find($id);

        if (!$ticket) {
            return response()->json(['error' => 'Ticket not found'], Response::HTTP_NOT_FOUND);
        }

        return response()->json(['data' => $ticket], Response::HTTP_OK);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['visitor_id']) || empty($data['exhibition_id']) || !isset($data['price']) || empty($data['visit_date'])) {
            return response()->json(['error' => 'Fields visitor_id, exhibition_id, price and visit_date are required'], Response::HTTP_BAD_REQUEST);
        }

        if (!Visitor::find($data['visitor_id'])) {
            return response()->json(['error' => 'Visitor not found by id ' . $data['visitor_id']], Response::HTTP_NOT_FOUND);
        }

        if (!Exhibition::find($data['exhibition_id'])) {
            return response()->json(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
        }

        $ticket = Ticket::create([
            'visitor_id' => (int) $data['visitor_id'],
            'exhibition_id' => (int) $data['exhibition_id'],
            'price' => $data['price'],
            'visit_date' => $data['visit_date'],
            'status' => $data['status'] ?? 'active',
        ]);

        $ticket->load(['visitor', 'exhibition']);

        return response()->json(['data' => $ticket], Response::HTTP_CREATED);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['error' => 'Ticket not found'], Response::HTTP_NOT_FOUND);
        }

        $data = $request->only(['visitor_id', 'exhibition_id', 'price', 'visit_date', 'status']);

        if (isset($data['visitor_id']) && !Visitor::find($data['visitor_id'])) {
            return response()->json(['error' => 'Visitor not found by id ' . $data['visitor_id']], Response::HTTP_NOT_FOUND);
        }

        if (isset($data['exhibition_id']) && !Exhibition::find($data['exhibition_id'])) {
            return response()->json(['error' => 'Exhibition not found by id ' . $data['exhibition_id']], Response::HTTP_NOT_FOUND);
        }

        $ticket->update($data);
        $ticket->load(['visitor', 'exhibition']);

        return response()->json(['data' => $ticket], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['error' => 'Ticket not found'], Response::HTTP_NOT_FOUND);
        }

        $ticket->delete();

        return response()->json(['message' => 'Ticket deleted', 'id' => $id], Response::HTTP_OK);
    }
}
