<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIncidentRequest;
use App\Models\Incident;
use Illuminate\Http\JsonResponse;

class IncidentController extends Controller
{
    public function store(StoreIncidentRequest $request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $data = $request->validated();

        $incident = Incident::create([
            'pool_id' => $data['pool_id'],
            'lesson_id' => $data['lesson_id'] ?? null,
            'visit_id' => $data['visit_id'] ?? null,
            'recorded_by_id' => $request->user()->id,
            'type' => $data['type'],
            'happened_at' => $data['happened_at'] ?? now()->toDateTimeString(),
            'description' => $data['description'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Mimoriadna udalosť bola zaznamenaná.',
                'incident' => $incident,
            ], 201);
        }

        return back()->with('success', 'Mimoriadna udalosť bola úspešne zaznamenaná.');
    }
}
