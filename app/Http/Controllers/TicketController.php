<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\StoreTicketTypeRequest;
use App\Http\Requests\UpdateTicketTypeRequest;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function store(StoreTicketRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $ticketType = TicketType::findOrFail($data['ticket_type_id']);

        if (! $ticketType->is_active) {
            throw ValidationException::withMessages([
                'ticket_type_id' => 'Tento typ vstupenky momentálne nie je v predaji.',
            ]);
        }

        $startDate = isset($data['valid_from'])
            ? \Illuminate\Support\Carbon::parse($data['valid_from'])
            : now();

        $validUntil = $ticketType->validity_days !== null
            ? $startDate->copy()->addDays($ticketType->validity_days)->toDateString()
            : $startDate->toDateString();

        $ticket = Ticket::create([
            'user_id' => $request->user()->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => $ticketType->price,
            'valid_until' => $validUntil,
            'remaining_entries' => $ticketType->total_entries ?? 1,
            'status' => 'valid',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Vstupenka bola zakúpená.',
                'ticket' => $ticket->load('ticketType'),
            ], 201);
        }

        return redirect()->back()->with('success', 'Vstupenka bola zakúpená.');
    }

    public function storeType(StoreTicketTypeRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $ticketType = TicketType::create([
            'name' => $data['name'],
            'type' => $data['type'],
            'price' => $data['price'],
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'total_entries' => $data['total_entries'] ?? null,
            'validity_days' => $data['validity_days'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Typ vstupu bol vytvorený.',
                'ticket_type' => $ticketType,
            ], 201);
        }

        return redirect()->back()->with('success', 'Typ vstupu bol vytvorený.');
    }

    public function updateType(UpdateTicketTypeRequest $request, TicketType $ticketType): JsonResponse|RedirectResponse
    {
        $ticketType->update($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Typ vstupu bol aktualizovaný.',
                'ticket_type' => $ticketType,
            ]);
        }

        return redirect()->back()->with('success', 'Typ vstupu bol aktualizovaný.');
    }
}
