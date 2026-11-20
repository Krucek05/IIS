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
                ['is_present' => $index % 2 === 0]
            );
        }

        $aqua = Course::where('name', 'Aqua fitness')->first();
        if ($aqua) {
            $aquaEnroll = $aqua->enrollments()->where('user_id', $customer->id)->first();
            if ($aquaEnroll) {
                foreach ($aqua->lessons as $lesson) {
                    Attendance::updateOrCreate(
                        ['enrollment_id' => $aquaEnroll->id, 'lesson_id' => $lesson->id],
                        ['is_present' => true]
                    );
                }
            }
        }

        $kids = Course::where('name', 'Plávanie pre deti (minulý kurz)')->first();
        if ($kids) {
            $kidsEnroll = $kids->enrollments()->where('user_id', $customer->id)->first();
            if ($kidsEnroll) {
                foreach ($kids->lessons as $lesson) {
                    Attendance::updateOrCreate(
                        ['enrollment_id' => $kidsEnroll->id, 'lesson_id' => $lesson->id],
                        ['is_present' => true]
                    );
                }
            }
        }
    }
}
