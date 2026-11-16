<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Incident;
use App\Models\Lesson;
use App\Models\Pool;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DatabaseRelationsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_cascades_deletes_correctly()
    {
        $user = User::factory()->create();
        $course = Course::create([
            'instructor_id' => $user->id,
            'name' => 'Swimming Course',
            'description' => 'Course for cascade testing',
            'capacity' => 20,
            'price' => 100.00,
            'status' => 'in_progress',
        ]);
        $pool = Pool::create([
            'name' => 'Test Pool',
            'capacity' => 50,
            'water_temperature' => 27.0,
            'type' => 'indoor',
            'is_active' => true,
        ]);
        $lesson = Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $pool->id,
            'starts_at' => '10:00:00',
            'ends_at' => '11:00:00',
        ]);
        $enrol = CourseEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);
        $attendance = Attendance::create([
            'enrollment_id' => $enrol->id,
            'lesson_id' => $lesson->id,
            'is_present' => true,
        ]);
        $ticketType = TicketType::create([
            'name' => 'Single Entry',
            'price' => 10.00,
            'duration_minutes' => 120,
            'total_entries' => 1,
            'validity_days' => 1,
            'type' => 'single',
            'is_active' => true,
        ]);
        $ticket = Ticket::create([
            'user_id' => $user->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => 10.00,
            'valid_until' => now()->addDays(7)->toDateString(),
            'remaining_entries' => 1,
            'status' => 'valid',
        ]);
        $visit = Visit::create([
            'ticket_id' => $ticket->id,
            'pool_id' => $pool->id,
            'recorded_by_id' => $user->id,
            'entered_at' => '09:00:00',
            'exited_at' => '10:00:00',
        ]);
        $incident = Incident::create([
            'pool_id' => $pool->id,
            'lesson_id' => $lesson->id,
            'visit_id' => $visit->id,
            'recorded_by_id' => $user->id,
            'type' => 'injury',
            'happened_at' => now()->toDateTimeString(),
            'description' => 'cascading test',
        ]);

        // Deleting the course should delete lesson, enrollment, attendance
        $course->delete();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->assertDatabaseMissing('lessons', ['id' => $lesson->id]);
        $this->assertDatabaseMissing('course_enrollments', ['id' => $enrol->id]);
        $this->assertDatabaseMissing('attendances', ['id' => $attendance->id]);

        // Deleting the visit should nullify the incident's visit_id
        $visit->delete();
        $incident->refresh();
        $this->assertNull($incident->visit_id);
    }
}
