<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Pool;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AdminPoolTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function admin_can_list_pools_with_active_visits_count(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin->value]);
        $customer = User::factory()->create(['role' => Role::Customer->value]);

        $pool = Pool::create([
            'name' => 'Plavecký bazén',
            'capacity' => 30,
            'water_temperature' => 26.5,
            'type' => 'indoor',
            'is_active' => true,
        ]);

        $ticketType = TicketType::create([
            'name' => 'Jednorazový vstup',
            'price' => 8.00,
            'duration_minutes' => 120,
            'total_entries' => 1,
            'validity_days' => 1,
            'type' => 'single',
            'is_active' => true,
        ]);

        $ticket = Ticket::create([
            'user_id' => $customer->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => 8.00,
            'valid_until' => now()->addDay()->toDateString(),
            'remaining_entries' => 1,
            'status' => 'valid',
        ]);

        // 1 active visit (exited_at is null) and 1 finished visit
        Visit::create([
            'ticket_id' => $ticket->id,
            'pool_id' => $pool->id,
            'recorded_by_id' => $admin->id,
            'entered_at' => '09:00:00',
            'exited_at' => null,
        ]);
        Visit::create([
            'ticket_id' => $ticket->id,
            'pool_id' => $pool->id,
            'recorded_by_id' => $admin->id,
            'entered_at' => '08:00:00',
            'exited_at' => '08:50:00',
        ]);

        $response = $this->actingAs($admin)->getJson('/admin/pools');

        $response->assertOk()
            ->assertJsonCount(1, 'pools')
            ->assertJsonPath('pools.0.name', 'Plavecký bazén')
            ->assertJsonPath('pools.0.active_visits_count', 1);
    }

    #[Test]
    public function admin_can_create_and_update_pool(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin->value]);

        $createResponse = $this->actingAs($admin)->postJson('/admin/pools', [
            'name' => 'Detský bazén',
            'capacity' => 20,
            'water_temperature' => 30.0,
            'type' => 'outdoor',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('pool.name', 'Detský bazén')
            ->assertJsonPath('pool.capacity', 20)
            ->assertJsonPath('pool.is_active', true);

        $poolId = $createResponse->json('pool.id');

        $updateResponse = $this->actingAs($admin)->patchJson("/admin/pools/{$poolId}", [
            'capacity' => 25,
            'water_temperature' => 31.0,
        ]);

        $updateResponse->assertOk()
            ->assertJsonPath('pool.capacity', 25);

        $this->assertDatabaseHas('pools', [
            'id' => $poolId,
            'capacity' => 25,
        ]);
    }

    #[Test]
    public function admin_cannot_reduce_capacity_below_active_occupancy_or_deactivate_occupied_pool(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin->value]);
        $customer = User::factory()->create(['role' => Role::Customer->value]);

        $pool = Pool::create([
            'name' => 'Relaxačný bazén',
            'capacity' => 10,
            'water_temperature' => 32.0,
            'type' => 'indoor',
            'is_active' => true,
        ]);

        $ticketType = TicketType::create([
            'name' => 'Vstup',
            'price' => 5.00,
            'type' => 'single',
            'is_active' => true,
        ]);

        $ticket = Ticket::create([
            'user_id' => $customer->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => 5.00,
            'status' => 'valid',
        ]);

        // 2 active visitors currently in the pool
        Visit::create([
            'ticket_id' => $ticket->id,
            'pool_id' => $pool->id,
            'recorded_by_id' => $admin->id,
            'entered_at' => '10:00:00',
            'exited_at' => null,
        ]);
        Visit::create([
            'ticket_id' => $ticket->id,
            'pool_id' => $pool->id,
            'recorded_by_id' => $admin->id,
            'entered_at' => '10:05:00',
            'exited_at' => null,
        ]);

        // Reducing capacity to 1 (when 2 are inside) must fail with 422
        $this->actingAs($admin)->patchJson("/admin/pools/{$pool->id}", [
            'capacity' => 1,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['capacity']);

        // Deactivating pool while 2 visitors are inside must fail with 422
        $this->actingAs($admin)->patchJson("/admin/pools/{$pool->id}", [
            'is_active' => false,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['is_active']);

        // Reducing capacity to 2 (equal to active visitors) succeeds
        $this->actingAs($admin)->patchJson("/admin/pools/{$pool->id}", [
            'capacity' => 2,
        ])->assertOk();
    }
}
