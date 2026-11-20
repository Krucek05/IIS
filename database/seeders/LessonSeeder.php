<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use App\Models\Pool;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $course = Course::where('name', 'Beginner swimming')->firstOrFail();
        $pool = Pool::where('name', 'Main pool')->firstOrFail();

        foreach ([
            ['date' => now()->toDateString(), 'starts_at' => '10:00:00', 'ends_at' => '11:00:00'],
            ['date' => now()->addDays(7)->toDateString(), 'starts_at' => '10:00:00', 'ends_at' => '11:00:00'],
            ['date' => now()->addDays(14)->toDateString(), 'starts_at' => '10:00:00', 'ends_at' => '11:00:00'],
            ['date' => now()->subDays(7)->toDateString(), 'starts_at' => '10:00:00', 'ends_at' => '11:00:00'],
        ] as $lesson) {
            $course->lessons()->updateOrCreate(
                ['date' => $lesson['date'], 'starts_at' => $lesson['starts_at']],
                [
                    'pool_id' => $pool->id,
                    'ends_at' => $lesson['ends_at'],
                ]
            );
        }

        $aquaCourse = Course::where('name', 'Aqua fitness')->first();
        if ($aquaCourse) {
            foreach ([
                ['date' => now()->toDateString(), 'starts_at' => '17:00:00', 'ends_at' => '18:00:00'],
                ['date' => now()->addDays(7)->toDateString(), 'starts_at' => '17:00:00', 'ends_at' => '18:00:00'],
            ] as $lesson) {
                $aquaCourse->lessons()->updateOrCreate(
                    ['date' => $lesson['date'], 'starts_at' => $lesson['starts_at']],
                    [
                        'pool_id' => $pool->id,
                        'ends_at' => $lesson['ends_at'],
                    ]
                );
            }
        }

        $kidsCourse = Course::where('name', 'Plávanie pre deti (minulý kurz)')->first();
        if ($kidsCourse) {
            foreach ([
                ['date' => now()->subMonths(1)->toDateString(), 'starts_at' => '15:00:00', 'ends_at' => '16:00:00'],
                ['date' => now()->subMonths(1)->addDays(7)->toDateString(), 'starts_at' => '15:00:00', 'ends_at' => '16:00:00'],
            ] as $lesson) {
                $kidsCourse->lessons()->updateOrCreate(
                    ['date' => $lesson['date'], 'starts_at' => $lesson['starts_at']],
                    [
                        'pool_id' => $pool->id,
                        'ends_at' => $lesson['ends_at'],
                    ]
                );
            }
        }
    }
}
