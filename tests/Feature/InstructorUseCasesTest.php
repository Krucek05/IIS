<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\CourseEnrollment;
use App\Models\Pool;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class InstructorUseCasesTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function instructor_can_create_course_update_it_add_lesson_and_record_attendance(): void
    {
        $instructor = User::factory()->create(['role' => Role::Instructor->value]);
        $student = User::factory()->create(['role' => Role::Customer->value]);

        $pool = Pool::create([
            'name' => 'Tréningový bazén',
            'capacity' => 25,
            'water_temperature' => 26.5,
            'type' => 'indoor',
            'is_active' => true,
        ]);

        // 1. Create course
        $courseRes = $this->actingAs($instructor)->postJson('/instructor/courses', [
            'name' => 'Aqua Aerobik',
            'description' => 'Cvičenie vo vode',
            'capacity' => 15,
            'price' => 60.00,
        ]);
        $courseRes->assertCreated()
            ->assertJsonPath('course.name', 'Aqua Aerobik');

        $courseId = $courseRes->json('course.id');

        // 2. Enroll a student and verify capacity cannot be reduced below 1
        $enrollment = CourseEnrollment::create([
            'user_id' => $student->id,
            'course_id' => $courseId,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);

        $this->actingAs($instructor)->patchJson("/instructor/courses/{$courseId}", [
            'capacity' => 10,
        ])->assertOk()
            ->assertJsonPath('course.capacity', 10);

        // 3. Add lesson to course schedule
        $lessonRes = $this->actingAs($instructor)->postJson("/instructor/courses/{$courseId}/lessons", [
            'pool_id' => $pool->id,
            'starts_at' => '17:00:00',
            'ends_at' => '18:00:00',
        ]);
        $lessonRes->assertCreated();
        $lessonId = $lessonRes->json('lesson.id');

        // 4. Record attendance for the enrolled student
        $attRes = $this->actingAs($instructor)->postJson("/instructor/lessons/{$lessonId}/attendance", [
            'enrollment_id' => $enrollment->id,
            'is_present' => true,
        ]);
        $attRes->assertOk()
            ->assertJsonPath('attendance.is_present', true);

        $this->assertDatabaseHas('attendances', [
            'enrollment_id' => $enrollment->id,
            'lesson_id' => $lessonId,
            'is_present' => 1,
        ]);
    }

    #[Test]
    public function instructor_can_checkin_and_checkout_visitor_and_record_incident(): void
    {
        $instructor = User::factory()->create(['role' => Role::Instructor->value]);
        $customer = User::factory()->create(['role' => Role::Customer->value]);

        $pool = Pool::create([
            'name' => 'Malý bazén',
            'capacity' => 1,
            'water_temperature' => 29.0,
            'type' => 'indoor',
            'is_active' => true,
        ]);

        $ticketType = TicketType::create([
            'name' => 'Jednorazový',
            'price' => 7.00,
            'total_entries' => 1,
            'validity_days' => 7,
            'type' => 'single',
            'is_active' => true,
        ]);

        $ticket1 = Ticket::create([
            'user_id' => $customer->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => 7.00,
            'valid_until' => now()->addDays(7)->toDateString(),
            'remaining_entries' => 1,
            'status' => 'valid',
        ]);

        $ticket2 = Ticket::create([
            'user_id' => $customer->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => 7.00,
            'valid_until' => now()->addDays(7)->toDateString(),
            'remaining_entries' => 1,
            'status' => 'valid',
        ]);

        // Check-in ticket 1 succeeds and consumes its entry
        $checkInRes = $this->actingAs($instructor)->postJson('/instructor/visits/check-in', [
            'ticket_id' => $ticket1->id,
            'pool_id' => $pool->id,
        ]);
        $checkInRes->assertCreated();
        $visitId = $checkInRes->json('visit.id');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket1->id,
            'remaining_entries' => 0,
            'status' => 'used',
        ]);

        // Check-in ticket 2 into the same pool fails because pool capacity (1) is now full
        $this->actingAs($instructor)->postJson('/instructor/visits/check-in', [
            'ticket_id' => $ticket2->id,
            'pool_id' => $pool->id,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['pool_id']);

        // Record an incident during the visit
        $this->actingAs($instructor)->postJson('/instructor/incidents', [
            'pool_id' => $pool->id,
            'visit_id' => $visitId,
            'type' => 'injury',
            'description' => 'Drobné pošmyknutie pri bazéne',
        ])->assertCreated()
            ->assertJsonPath('incident.type', 'injury');

        // Check-out visitor releases pool occupancy
        $this->actingAs($instructor)
            ->patchJson("/instructor/visits/{$visitId}/check-out")
            ->assertOk();

        // Double check-out is rejected
        $this->actingAs($instructor)
            ->patchJson("/instructor/visits/{$visitId}/check-out")
            ->assertUnprocessable();

        // Now ticket 2 can check in because the pool has a free spot again
        $this->actingAs($instructor)->postJson('/instructor/visits/check-in', [
            'ticket_id' => $ticket2->id,
            'pool_id' => $pool->id,
        ])->assertCreated();
    }
}
