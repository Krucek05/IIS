<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerHistoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $tickets = $user->tickets()
            ->with(['ticketType', 'visits.pool'])
            ->orderByDesc('id')
            ->get();

        $enrollments = $user->courseEnrollments()
            ->with(['course.instructor:id,first_name,last_name', 'attendances.lesson.pool:id,name'])
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'tickets' => $tickets,
            'enrollments' => $enrollments,
        ]);
    }
}
