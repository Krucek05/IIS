<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Incident;
use App\Models\Lesson;
use App\Models\Pool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_has_all_expected_tables()
    {
        $tables = [
            'users',
            'pools',
            'ticket_types',
            'tickets',
            'opening_hours',
            'visits',
            'courses',
            'lessons',
            'course_enrollments',
            'attendances',
            'incidents',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(
                Schema::hasTable($table),
                "Table {$table} does not exist"
            );
        }
    }

    #[Test]
    public function relationships_work_as_expected()
    {
        $user = User::factory()->create();
        $pool = Pool::create([
            'name' => 'Main Pool',
            'capacity' => 50,
            'water_temperature' => 27.5,
            'type' => 'indoor',
            'is_active' => true,
        ]);
        $course = Course::create([
            'instructor_id' => $user->id,
            'name' => 'Swimming 101',
            'description' => 'Beginner swimming course',
            'capacity' => 20,
            'price' => 100.00,
            'status' => 'in_progress',
        ]);
        $lesson = Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $pool->id,
            'starts_at' => '10:00:00',
            'ends_at' => '11:00:00',
        ]);
        $enrollment = CourseEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);
        $attendance = Attendance::create([
            'enrollment_id' => $enrollment->id,
            'lesson_id' => $lesson->id,
            'is_present' => true,
        ]);

        $this->assertTrue($enrollment->user->is($user));
        $this->assertTrue($enrollment->course->is($course));
        $this->assertTrue($attendance->enrollment->is($enrollment));
        $this->assertTrue($attendance->lesson->is($lesson));
    }

    #[Test]
    public function incident_can_have_nullable_visit()
    {
        $user = User::factory()->create();
        $pool = Pool::create([
            'name' => 'Outdoor Pool',
            'capacity' => 100,
            'water_temperature' => 24.0,
            'type' => 'outdoor',
            'is_active' => true,
        ]);
        $course = Course::create([
            'instructor_id' => $user->id,
            'name' => 'Advanced Swimming',
            'description' => 'Advanced swimming course',
            'capacity' => 15,
            'price' => 120.00,
            'status' => 'in_progress',
        ]);
        $lesson = Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $pool->id,
            'starts_at' => '14:00:00',
            'ends_at' => '15:00:00',
        ]);

        // Incident without a visit_id
        $incident = Incident::create([
            'pool_id' => $pool->id,
            'lesson_id' => $lesson->id,
            'recorded_by_id' => $user->id,
            'type' => 'technical',
            'happened_at' => now()->toDateTimeString(),
            'description' => 'Test incident without visit',
        ]);

        $this->assertNull($incident->visit);
        $this->assertTrue($incident->lesson->is($lesson));
    }

    #[Test]
    public function seeders_populate_database_correctly()
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@example.test', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'instructor@example.test', 'role' => 'instructor']);
        $this->assertDatabaseHas('users', ['email' => 'customer@example.test', 'role' => 'customer']);
        $this->assertDatabaseHas('pools', ['name' => 'Main pool']);
        $this->assertDatabaseHas('courses', ['name' => 'Beginner swimming']);
        $this->assertGreaterThan(0, \App\Models\Ticket::count());
        $this->assertGreaterThan(0, \App\Models\Visit::count());
        $this->assertGreaterThan(0, \App\Models\Incident::count());
    }
}
