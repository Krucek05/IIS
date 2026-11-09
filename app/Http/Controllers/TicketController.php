<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function store(StoreTicketRequest $request): JsonResponse
    {
        $data = $request->validated();
        $ticketType = TicketType::findOrFail($data['ticket_type_id']);

        if (! $ticketType->is_active) {
            throw ValidationException::withMessages([
                'ticket_type_id' => 'Tento typ vstupenky momentálne nie je v predaji.',
            ]);
        }

        $validUntil = $ticketType->validity_days !== null
            ? now()->addDays($ticketType->validity_days)->toDateString()
            : now()->toDateString();

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => $ticketType->price,
            'valid_until' => $validUntil,
            'remaining_entries' => $ticketType->total_entries ?? 1,
            'status' => 'valid',
        ]);

        return response()->json([
            'message' => 'Vstupenka bola zakúpená.',
            'ticket' => $ticket->load('ticketType'),
        ], 201);
    }
}
