<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckInVisitRequest;
use App\Models\Pool;
use App\Models\Ticket;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VisitController extends Controller
{
    public function checkIn(CheckInVisitRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();
        $staff = $request->user();

        $visit = DB::transaction(function () use ($data, $staff) {
            $pool = Pool::whereKey($data['pool_id'])->lockForUpdate()->firstOrFail();
            $ticket = Ticket::whereKey($data['ticket_id'])->lockForUpdate()->firstOrFail();

            if (! $pool->is_active) {
                throw ValidationException::withMessages([
                    'pool_id' => 'Tento bazén je momentálne mimo prevádzky.',
                ]);
            }

            $activeVisitsInPool = $pool->visits()->whereNull('exited_at')->count();
            if ($activeVisitsInPool >= $pool->capacity) {
                throw ValidationException::withMessages([
                    'pool_id' => 'Kapacita bazéna je naplnená.',
                ]);
            }

            if ($ticket->status !== 'valid') {
                throw ValidationException::withMessages([
                    'ticket_id' => 'Vstupenka už nie je platná.',
                ]);
            }

            if ($ticket->valid_until !== null && $ticket->valid_until->lt(now()->startOfDay())) {
                $ticket->update(['status' => 'expired']);

                throw ValidationException::withMessages([
                    'ticket_id' => 'Platnosť vstupenky vypršala.',
                ]);
            }

            if ($ticket->remaining_entries !== null && $ticket->remaining_entries <= 0) {
                $ticket->update(['status' => 'used']);

                throw ValidationException::withMessages([
                    'ticket_id' => 'Na vstupenke nezostávajú žiadne voľné vstupy.',
                ]);
            }

            $alreadyInside = $ticket->visits()->whereNull('exited_at')->exists();
            if ($alreadyInside) {
                throw ValidationException::withMessages([
                    'ticket_id' => 'Návštevník s touto vstupenkou sa už nachádza v bazéne.',
                ]);
            }

            if ($ticket->remaining_entries !== null) {
                $newRemaining = $ticket->remaining_entries - 1;
                $ticket->update([
                    'remaining_entries' => $newRemaining,
                    'status' => $newRemaining === 0 ? 'used' : 'valid',
                ]);
            }

            return Visit::create([
                'ticket_id' => $ticket->id,
                'pool_id' => $pool->id,
                'recorded_by_id' => $staff->id,
                'entered_at' => now()->toTimeString(),
                'exited_at' => null,
            ]);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Príchod návštevníka bol zaznamenaný.',
                'visit' => $visit,
            ], 201);
        }

        return back()->with('success', 'Príchod návštevníka bol zaznamenaný.');
    }

    public function checkOut(Visit $visit): JsonResponse|RedirectResponse
    {
        if ($visit->exited_at !== null) {
            throw ValidationException::withMessages([
                'visit' => 'Odchod pre túto návštevu už bol zaznamenaný.',
            ]);
        }

        $visit->update([
            'exited_at' => now()->toTimeString(),
        ]);

        if (request()->wantsJson()) {
            return response()->json([
                'message' => 'Odchod návštevníka bol zaznamenaný.',
                'visit' => $visit,
            ]);
        }

        return back()->with('success', 'Odchod návštevníka bol zaznamenaný.');
    }
}
