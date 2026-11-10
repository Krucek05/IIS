<?php

namespace App\Http\Controllers;

use App\Models\Pool;
use Illuminate\Http\JsonResponse;

class PoolOccupancyController extends Controller
{
    public function index(): JsonResponse
    {
        $pools = Pool::query()
            ->where('is_active', true)
            ->withCount([
                'visits as active_visits_count' => function ($query) {
                    $query->whereNull('exited_at');
                },
            ])
            ->orderBy('id')
            ->get()
            ->map(function (Pool $pool) {
                $pool->available_spots = max(0, $pool->capacity - $pool->active_visits_count);

                return $pool;
            });

        return response()->json([
            'pools' => $pools,
        ]);
    }
}
