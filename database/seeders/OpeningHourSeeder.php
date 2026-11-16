<?php

namespace Database\Seeders;

use App\Models\OpeningHour;
use Illuminate\Database\Seeder;

class OpeningHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 7) as $dayOfWeek) {
            OpeningHour::updateOrCreate(
                [
                    'pool_id' => null,
                    'day_of_week' => $dayOfWeek,
                ],
                [
                    'open_from' => $dayOfWeek <= 5 ? '06:00:00' : '08:00:00',
                    'open_to' => $dayOfWeek <= 5 ? '21:00:00' : '20:00:00',
                ]
            );
        }
    }
}
