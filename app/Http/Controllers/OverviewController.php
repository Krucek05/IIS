<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\OpeningHour;
use App\Models\Pool;
use App\Models\TicketType;
use Illuminate\Support\Carbon;

class OverviewController extends Controller
{
    public function index()
    {
        $daysOfWeek = [
            1 => 'Pondelok',
            2 => 'Utorok',
            3 => 'Streda',
            4 => 'Štvrtok',
            5 => 'Piatok',
            6 => 'Sobota',
            7 => 'Nedeľa',
        ];

        $pools = Pool::where('is_active', true)
            ->withCount([
                'visits as current_visitors' => function ($q) {
                    $q->whereNull('exited_at');
                },
            ])
            ->get();

        $courses = Course::with([
            'instructor:id,first_name,last_name',
            'lessons' => function ($q) {
                $q->orderBy('starts_at');
            },
        ])
            ->withCount([
                'enrollments as enrolled_count' => function ($q) {
                    $q->where('status', 'enrolled');
                },
            ])
            ->get();

        $ticketTypes = TicketType::where('is_active', true)->get();

        $mainPoolId = $pools->first()?->id;

        $openingHours = OpeningHour::where('pool_id', $mainPoolId)
            ->orderBy('day_of_week')
            ->get()
            ->map(function ($item) use ($daysOfWeek) {
                return [
                    'day' => $daysOfWeek[$item->day_of_week] ?? ('Deň ' . $item->day_of_week),
                    'time' => substr($item->open_from, 0, 5) . ' - ' . substr($item->open_to, 0, 5),
                ];
            });

        $todayOpeningHour = OpeningHour::where('pool_id', $mainPoolId)
            ->where('day_of_week', Carbon::now()->dayOfWeekIso)
            ->first();

        $todayHours = $todayOpeningHour
            ? substr($todayOpeningHour->open_from, 0, 5) . ' - ' . substr($todayOpeningHour->open_to, 0, 5)
            : 'Zatvorené';

        return view('overview', [
            'pools' => $pools,
            'courses' => $courses,
            'ticketTypes' => $ticketTypes,
            'openingHours' => $openingHours,
            'todayHours' => $todayHours,
            'currentDateTime' => Carbon::now()->locale('sk')->isoFormat('D. MMMM YYYY, HH:mm'),
            'lastUpdated' => Carbon::now()->format('H:i:s'),
        ]);
    }
}

