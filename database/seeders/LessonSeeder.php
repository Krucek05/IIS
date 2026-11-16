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
            ['starts_at' => '10:00:00', 'ends_at' => '11:00:00'],
            ['starts_at' => '11:00:00', 'ends_at' => '12:00:00'],
        ] as $lesson) {
            $course->lessons()->updateOrCreate(
                ['starts_at' => $lesson['starts_at']],
                [
                    'pool_id' => $pool->id,
                    'ends_at' => $lesson['ends_at'],
                ]
            );
        }
    }
}
