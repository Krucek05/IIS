<?php

namespace Database\Seeders;

use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.test')->firstOrFail();
        $ticketType = TicketType::where('name', 'Ten-entry pass')->firstOrFail();

        $customer->tickets()->updateOrCreate(
            ['ticket_type_id' => $ticketType->id],
            [
                'price_paid' => $ticketType->price,
                'valid_until' => now()->addDays(30)->toDateString(),
                'remaining_entries' => 8,
                'status' => 'valid',
            ]
        );
    }
}
