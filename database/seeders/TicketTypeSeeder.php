<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ticketTypes = [
            [
                'name' => 'Single entry',
                'type' => 'single',
                'price' => 120,
                'duration_minutes' => null,
                'total_entries' => 1,
                'validity_days' => null,
            ],
            [
                'name' => 'Two-hour entry',
                'type' => 'timed',
                'price' => 180,
                'duration_minutes' => 120,
                'total_entries' => null,
                'validity_days' => null,
            ],
            [
                'name' => 'Ten-entry pass',
                'type' => 'pass',
                'price' => 900,
                'duration_minutes' => null,
                'total_entries' => 10,
                'validity_days' => 30,
            ],
        ];

        foreach ($ticketTypes as $ticketType) {
            TicketType::updateOrCreate(
                ['name' => $ticketType['name']],
                $ticketType
            );
        }
    }
}
