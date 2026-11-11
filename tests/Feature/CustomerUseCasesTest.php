<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Course;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CustomerUseCasesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function customer_can_update_own_profile(): void
    {
        $customer = User::factory()->create([
            'first_name' => 'Jana',
            'last_name' => 'Kovacova',
            'role' => Role::Customer->value,
        ]);

        $response = $this->actingAs($customer)->patchJson('/profile', [
            'first_name' => 'Janka',
            'phone' => '+421911222333',
        ]);

        $response->assertOk()
            ->assertJsonPath('user.first_name', 'Janka')
            ->assertJsonPath('user.phone', '+421911222333');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'first_name' => 'Janka',
            'phone' => '+421911222333',
        ]);
    }

    #[Test]
    public function customer_can_buy_active_ticket_or_pass_and_see_it_in_history(): void
    {
        $customer = User::factory()->create(['role' => Role::Customer->value]);

        $passType = TicketType::create([
            'name' => '10-vstupová permanentka',
            'price' => 45.00,
            'total_entries' => 10,
            'validity_days' => 60,
            'type' => 'pass',
            'is_active' => true,
        ]);

        $buyResponse = $this->actingAs($customer)->postJson('/tickets', [
            'ticket_type_id' => $passType->id,
        ]);

        $buyResponse->assertCreated()
            ->assertJsonPath('ticket.price_paid', '45.00')
            ->assertJsonPath('ticket.remaining_entries', 10)
            ->assertJsonPath('ticket.status', 'valid');

        $historyResponse = $this->actingAs($customer)->getJson('/my/history');

        $historyResponse->assertOk()
            ->assertJsonCount(1, 'tickets')
            ->assertJsonPath('tickets.0.ticket_type.name', '10-vstupová permanentka');
    }

    #[Test]
    public function customer_can_enroll_in_course_and_capacity_and_duplicate_checks_are_enforced(): void
    {
        $instructor = User::factory()->create(['role' => Role::Instructor->value]);
        $customer1 = User::factory()->create(['role' => Role::Customer->value]);
        $customer2 = User::factory()->create(['role' => Role::Customer->value]);

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'name' => 'Individuálny kurz',
            'description' => 'Kapacita iba 1 miesto',
            'capacity' => 1,
            'price' => 80.00,
            'status' => 'in_progress',
        ]);

        // First customer enrolls successfully
        $this->actingAs($customer1)
            ->postJson("/courses/{$course->id}/enroll")
            ->assertCreated()
            ->assertJsonPath('enrollment.status', 'enrolled');

        // Duplicate enrollment by same customer is rejected (422)
        $this->actingAs($customer1)
            ->postJson("/courses/{$course->id}/enroll")
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['course']);

        // Second customer cannot enroll because capacity (1) is now full (422)
        $this->actingAs($customer2)
            ->postJson("/courses/{$course->id}/enroll")
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['course']);

        // Customer 1 sees the enrollment in history
        $this->actingAs($customer1)
            ->getJson('/my/history')
            ->assertOk()
            ->assertJsonCount(1, 'enrollments')
            ->assertJsonPath('enrollments.0.course.name', 'Individuálny kurz');
    }
}
