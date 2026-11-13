<?php

namespace App\Http\Controllers;

use App\Models\TicketType;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerHistoryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $user = $request->user();

        $tickets = $user->tickets()
            ->with(['ticketType', 'visits.pool'])
            ->orderByDesc('id')
            ->get();

        $enrollments = $user->courseEnrollments()
            ->with(['course.instructor:id,first_name,last_name', 'course.lessons', 'attendances.lesson.pool:id,name'])
            ->orderByDesc('id')
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'tickets' => $tickets,
                'enrollments' => $enrollments,
            ]);
        }

        $ticketTypes = TicketType::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        $visits = Visit::query()
            ->whereHas('ticket', fn ($query) => $query->where('user_id', $user->id))
            ->with(['pool', 'ticket.ticketType'])
            ->orderByDesc('id')
            ->get();

        $activePass = $tickets->first(function ($ticket) {
            return $ticket->status === 'valid'
                && $ticket->remaining_entries > 0
                && ($ticket->ticketType?->total_entries ?? 1) > 1;
        });

        return view('registered-overview', [
            'ticketTypes' => $ticketTypes,
            'visits' => $visits,
            'enrollments' => $enrollments,
            'activePass' => $activePass,
        ]);
    }
}
