<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\OpeningHour;
use App\Models\Pool;
use App\Models\TicketType;
use Illuminate\Support\Carbon;
use Throwable;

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

        try {
            // Skúsime načítať reálne dáta z databázy
            $pools = Pool::where('is_active', true)
                ->withCount([
                    'visits as current_visitors' => function ($q) {
                        $q->whereNull('exited_at');
                    }
                ])
                ->get();

            $courses = Course::with(['instructor', 'lessons' => function ($q) {
                $q->orderBy('starts_at');
            }])
                ->withCount('enrollments')
                ->get();

            $ticketTypes = TicketType::where('is_active', true)->get();

            $openingHours = OpeningHour::whereNull('pool_id')
                ->orderBy('day_of_week')
                ->get()
                ->map(function ($item) use ($daysOfWeek) {
                    return [
                        'day' => $daysOfWeek[$item->day_of_week] ?? ('Deň ' . $item->day_of_week),
                        'time' => substr($item->open_from, 0, 5) . ' - ' . substr($item->open_to, 0, 5),
                    ];
                });

            $todayOpeningHour = OpeningHour::whereNull('pool_id')
                ->where('day_of_week', Carbon::now()->dayOfWeekIso)
                ->first();

            $todayHours = $todayOpeningHour
                ? substr($todayOpeningHour->open_from, 0, 5) . ' - ' . substr($todayOpeningHour->open_to, 0, 5)
                : 'Zatvorené';

            // Ak je databáza prázdna (nenašli sa bazény), použijeme vzorové dáta
            if ($pools->isEmpty()) {
                throw new \Exception('Database is empty, fallback to sample data');
            }
        } catch (Throwable $e) {
            $isWeekend = Carbon::now()->isWeekend();
            $todayHours = $isWeekend ? '08:00 - 20:00' : '06:00 - 21:00';
            // Záložné (mock) dáta v prípade, že databáza ešte nebeží alebo nie je naplnená
            $pools = collect([
                (object) [
                    'name' => 'Hlavný plavecký bazén',
                    'type' => 'Vnútorný (25m)',
                    'water_temperature' => 27.5,
                    'capacity' => 120,
                    'current_visitors' => 74,
                ],
                (object) [
                    'name' => 'Detský bazénik',
                    'type' => 'Vnútorný',
                    'water_temperature' => 31.0,
                    'capacity' => 30,
                    'current_visitors' => 12,
                ],
                (object) [
                    'name' => 'Vonkajší relaxačný bazén',
                    'type' => 'Vonkajší',
                    'water_temperature' => 26.0,
                    'capacity' => 80,
                    'current_visitors' => 25,
                ],
            ]);

            $courses = collect([
                (object) [
                    'name' => 'Základy plávania pre dospelých',
                    'instructor_name' => 'Mgr. Peter Plavec',
                    'schedule' => 'Po, St 17:00 - 18:00',
                    'enrollments_count' => 8,
                    'capacity' => 10,
                    'price' => 1500,
                ],
                (object) [
                    'name' => 'Aqua Aerobik',
                    'instructor_name' => 'Jana Pohybová',
                    'schedule' => 'Ut, Št 18:30 - 19:30',
                    'enrollments_count' => 15,
                    'capacity' => 15,
                    'price' => 1200,
                ],
                (object) [
                    'name' => 'Zdokonaľovací plavecký tréning',
                    'instructor_name' => 'Mgr. Peter Plavec',
                    'schedule' => 'Pia 16:30 - 18:00',
                    'enrollments_count' => 4,
                    'capacity' => 8,
                    'price' => 1800,
                ],
            ]);

            $ticketTypes = collect([
                (object) [
                    'name' => 'Jednorazový vstup (dospelý)',
                    'validity' => 'Jednorazový (celodenný)',
                    'price' => 150,
                ],
                (object) [
                    'name' => 'Jednorazový vstup (dieťa / ZŤP)',
                    'validity' => 'Jednorazový (celodenný)',
                    'price' => 90,
                ],
                (object) [
                    'name' => 'Časový lístok (2 hodiny)',
                    'validity' => '120 minút',
                    'price' => 100,
                ],
                (object) [
                    'name' => 'Permanentka 10 vstupov',
                    'validity' => 'Platnosť 90 dní (10 vstupov)',
                    'price' => 1200,
                ],
            ]);

            $openingHours = collect([
                ['day' => 'Pondelok - Piatok', 'time' => '06:00 - 21:00'],
                ['day' => 'Sobota', 'time' => '08:00 - 20:00'],
                ['day' => 'Nedeľa & Sviatky', 'time' => '08:00 - 19:00'],
            ]);
        }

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

