<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePoolRequest;
use App\Http\Requests\UpdatePoolRequest;
use App\Models\Pool;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class PoolController extends Controller
{
    public function index(): JsonResponse
    {
        $pools = Pool::query()
            ->withCount(['visits as active_visits_count' => function ($query) {
                $query->whereNull('exited_at');
            }])
            ->orderBy('id')
            ->get();

        return response()->json([
            'pools' => $pools,
        ]);
    }

    public function store(StorePoolRequest $request): JsonResponse
    {
        $data = $request->validated();

        $pool = Pool::create([
            'name' => $data['name'],
            'capacity' => $data['capacity'],
            'water_temperature' => $data['water_temperature'] ?? null,
            'type' => $data['type'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        return response()->json([
            'message' => 'Bazén bol vytvorený.',
            'pool' => $pool,
        ], 201);
    }

    public function update(UpdatePoolRequest $request, Pool $pool): JsonResponse
    {
        $data = $request->validated();

        $activeVisitors = $pool->visits()->whereNull('exited_at')->count();

        if (array_key_exists('capacity', $data) && $data['capacity'] < $activeVisitors) {
            throw ValidationException::withMessages([
                'capacity' => "Kapacitu nie je možné znížiť pod aktuálny počet návštevníkov v bazéne ({$activeVisitors}).",
            ]);
        }

        if (array_key_exists('is_active', $data) && ! $data['is_active'] && $activeVisitors > 0) {
            throw ValidationException::withMessages([
                'is_active' => "Bazén nie je možné deaktivovať, kým sa v ňom nachádzajú návštevníci ({$activeVisitors}).",
            ]);
        }

        $pool->update($data);

        return response()->json([
            'message' => 'Bazén bol aktualizovaný.',
            'pool' => $pool,
        ]);
    }
}
