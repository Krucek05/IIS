<?php

namespace App\Http\Controllers;

use App\Models\Pool;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicInfoController extends Controller
{
    public function index(Request $request): JsonResponse|View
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

        if ($request->wantsJson()) {
            return response()->json([
                'ticket_types' => $ticketTypes,
                'pools' => $pools,
            ]);
        }

        return view('info.index', [
            'ticketTypes' => $ticketTypes,
            'pools' => $pools,
        ]);
    }
}
