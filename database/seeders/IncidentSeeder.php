<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Incident;
use App\Models\Pool;
use App\Models\User;
use Illuminate\Database\Seeder;

class IncidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pool = Pool::where('name', 'Main pool')->firstOrFail();
        $course = Course::where('name', 'Beginner swimming')->firstOrFail();
        $lesson = $course->lessons()->where('starts_at', '10:00:00')->firstOrFail();
        $recorder = User::where('email', 'instructor@example.test')->firstOrFail();

        Incident::updateOrCreate(
            [
                'pool_id' => $pool->id,
                'lesson_id' => $lesson->id,
                'recorded_by_id' => $recorder->id,
                'happened_at' => '2026-10-14 10:30:00',
            ],
            [
                'type' => 'technical',
                'description' => 'A poolside shower was temporarily out of service.',
            ]
        );
    }
}
