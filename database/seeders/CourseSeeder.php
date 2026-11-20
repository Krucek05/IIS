<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $instructor = User::where('email', 'instructor@example.test')->firstOrFail();

        $instructor->coursesAsInstructor()->updateOrCreate(
            ['name' => 'Beginner swimming'],
            [
                'description' => 'An introductory swimming course for adults.',
                'capacity' => 12,
                'price' => 500,
                'status' => 'in_progress',
            ]
        );

        $instructor->coursesAsInstructor()->updateOrCreate(
            ['name' => 'Aqua fitness'],
            [
                'description' => 'Dynamické cvičenie vo vode s pomôckami.',
                'capacity' => 15,
                'price' => 600,
                'status' => 'in_progress',
            ]
        );

        $instructor->coursesAsInstructor()->updateOrCreate(
            ['name' => 'Plávanie pre deti (minulý kurz)'],
            [
                'description' => 'Základný plavecký výcvik pre deti.',
                'capacity' => 10,
                'price' => 450,
                'status' => 'completed',
            ]
        );
    }
}
