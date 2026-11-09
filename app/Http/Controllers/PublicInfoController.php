<?php

namespace App\Http\Controllers;

use App\Models\Pool;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;

class PublicInfoController extends Controller
{
    public function index(): JsonResponse
    {
        $ticketTypes = TicketType::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        $pools = Pool::query()
            ->where('is_active', true)
            ->with(['openingHours' => function ($query) {
                $query->orderBy('day_of_week')->orderBy('open_from');
            }])
            ->orderBy('id')
            ->get();

        return response()->json([
            'ticket_types' => $ticketTypes,
            'pools' => $pools,
        ]);
    }
}
