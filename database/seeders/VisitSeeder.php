<?php

namespace Database\Seeders;

use App\Models\Pool;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::where('email', 'customer@example.test')->firstOrFail();
        /** @var Ticket $ticket */
        $ticket = $customer->tickets()
            ->whereHas('ticketType', fn ($query) => $query->where('name', 'Ten-entry pass'))
            ->firstOrFail();
        $pool = Pool::where('name', 'Main pool')->firstOrFail();
        $recorder = User::where('email', 'instructor@example.test')->firstOrFail();

        $ticket->visits()->updateOrCreate(
            [
                'pool_id' => $pool->id,
                'entered_at' => '09:00:00',
            ],
            [
                'recorded_by_id' => $recorder->id,
                'exited_at' => '10:00:00',
            ]
        );
    }
}
