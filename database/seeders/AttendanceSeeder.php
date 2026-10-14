<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.test')->firstOrFail();
        $course = Course::where('name', 'Beginner swimming')->firstOrFail();
        $enrollment = $course->enrollments()
            ->where('user_id', $customer->id)
            ->firstOrFail();

        foreach ($course->lessons()->orderBy('starts_at')->get() as $index => $lesson) {
            Attendance::updateOrCreate(
                [
                    'enrollment_id' => $enrollment->id,
                    'lesson_id' => $lesson->id,
                ],
                ['is_present' => $index === 0]
            );
        }
    }
}
