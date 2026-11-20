<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseEnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.test')->firstOrFail();
        $course = Course::where('name', 'Beginner swimming')->firstOrFail();

        $course->enrollments()->updateOrCreate(
            ['user_id' => $customer->id],
            [
                'enrolled_at' => now()->toDateString(),
                'status' => 'enrolled',
            ]
        );

        $aqua = Course::where('name', 'Aqua fitness')->first();
        if ($aqua) {
            $aqua->enrollments()->updateOrCreate(
                ['user_id' => $customer->id],
                ['enrolled_at' => now()->toDateString(), 'status' => 'enrolled']
            );
        }

        $kids = Course::where('name', 'Plávanie pre deti (minulý kurz)')->first();
        if ($kids) {
            $kids->enrollments()->updateOrCreate(
                ['user_id' => $customer->id],
                ['enrolled_at' => now()->subMonths(1)->toDateString(), 'status' => 'enrolled']
            );
        }
    }
}
