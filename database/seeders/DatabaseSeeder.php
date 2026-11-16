<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PoolSeeder::class,
            OpeningHourSeeder::class,
            TicketTypeSeeder::class,
            CourseSeeder::class,
            LessonSeeder::class,
            CourseEnrollmentSeeder::class,
            AttendanceSeeder::class,
            TicketSeeder::class,
            VisitSeeder::class,
            IncidentSeeder::class,
        ]);
    }
}