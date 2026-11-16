<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Models\Pool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class DatabaseUniqueConstraintsTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function course_enrollment_composite_key_is_unique()
    {
        $user = User::factory()->create();
        $course = Course::create([
            'instructor_id' => $user->id,
            'name' => 'Swimming Course',
            'description' => 'Course for unique constraint test',
            'capacity' => 20,
            'price' => 100.00,
            'status' => 'in_progress',
        ]);

        // first enrollment
        CourseEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);

        // second enrollment with same pair should fail
        $this->expectException(\Illuminate\Database\QueryException::class);
        CourseEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);
    }

    #[Test]
    public function attendance_composite_key_is_unique()
    {
        $user = User::factory()->create();
        $course = Course::create([
            'instructor_id' => $user->id,
            'name' => 'Swimming Course',
            'description' => 'Course for attendance unique constraint test',
            'capacity' => 20,
            'price' => 100.00,
            'status' => 'in_progress',
        ]);
        $pool = Pool::create([
            'name' => 'Main Pool',
            'capacity' => 50,
            'water_temperature' => 27.0,
            'type' => 'indoor',
            'is_active' => true,
        ]);
        $enrollment = CourseEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);
        $lesson = Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $pool->id,
            'starts_at' => '10:00:00',
            'ends_at' => '11:00:00',
        ]);

        // first attendance
        Attendance::create([
            'enrollment_id' => $enrollment->id,
            'lesson_id' => $lesson->id,
            'is_present' => true,
        ]);

        // duplicate should fail
        $this->expectException(\Illuminate\Database\QueryException::class);
        Attendance::create([
            'enrollment_id' => $enrollment->id,
            'lesson_id' => $lesson->id,
            'is_present' => false,
        ]);
    }
}
