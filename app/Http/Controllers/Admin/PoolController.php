<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePoolRequest;
use App\Http\Requests\UpdateOpeningHourRequest;
use App\Http\Requests\UpdatePoolRequest;
use App\Models\OpeningHour;
use App\Models\Pool;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PoolController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $pools = Pool::query()
            ->withCount(['visits as active_visits_count' => function ($query) {
                $query->whereNull('exited_at');
            }])
            ->orderBy('id')
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'pools' => $pools,
            ]);
        }

        $openingHours = OpeningHour::whereNull('pool_id')
            ->orderBy('day_of_week')
            ->get();

        $ticketTypes = TicketType::orderBy('id')->get();

        return view('admin.pools', [
            'pools' => $pools,
            'openingHours' => $openingHours,
            'ticketTypes' => $ticketTypes,
        ]);
    }

    public function store(StorePoolRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $pool = Pool::create([
            'name' => $data['name'],
            'capacity' => $data['capacity'],
            'water_temperature' => $data['water_temperature'] ?? null,
            'type' => $data['type'],
            'is_active' => $data['is_active'] ?? true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Bazén bol vytvorený.',
                'pool' => $pool,
            ], 201);
        }

        return redirect()->back()->with('success', 'Bazén bol vytvorený.');
    }

    public function update(UpdatePoolRequest $request, Pool $pool): JsonResponse|RedirectResponse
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

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Bazén bol aktualizovaný.',
                'pool' => $pool,
            ]);
        }

        return redirect()->back()->with('success', 'Bazén bol aktualizovaný.');
    }

    public function updateOpeningHour(UpdateOpeningHourRequest $request, OpeningHour $openingHour): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        $openingHour->update([
            'open_from' => $data['open_from'] . ':00',
            'open_to' => $data['open_to'] . ':00',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Otváracie hodiny boli aktualizované.',
                'opening_hour' => $openingHour,
            ]);
        }

        return redirect()->back()->with('success', 'Otváracie hodiny boli aktualizované.');
    }
}
