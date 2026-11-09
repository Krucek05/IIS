<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Models\OpeningHour;
use App\Models\Pool;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PublicVisitorTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function visitor_can_browse_courses_with_instructor_lessons_and_available_spots(): void
    {
        $instructor = User::factory()->create([
            'first_name' => 'Peter',
            'last_name' => 'Novak',
            'role' => 'instructor',
        ]);
        $student = User::factory()->create(['role' => 'customer']);

        $pool = Pool::create([
            'name' => 'Hlavný bazén',
            'capacity' => 40,
            'water_temperature' => 27.0,
            'type' => 'indoor',
            'is_active' => true,
        ]);

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'name' => 'Plávanie pre deti',
            'description' => 'Kurz plávania pre začiatočníkov',
            'capacity' => 10,
            'price' => 50.00,
            'status' => 'in_progress',
        ]);

        Lesson::create([
            'course_id' => $course->id,
            'pool_id' => $pool->id,
            'starts_at' => '15:00:00',
            'ends_at' => '16:00:00',
        ]);

        CourseEnrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'enrolled_at' => now()->toDateString(),
            'status' => 'enrolled',
        ]);

        $response = $this->getJson('/courses');

        $response->assertOk()
            ->assertJsonCount(1, 'courses')
            ->assertJsonPath('courses.0.name', 'Plávanie pre deti')
            ->assertJsonPath('courses.0.enrolled_count', 1)
            ->assertJsonPath('courses.0.available_spots', 9)
            ->assertJsonPath('courses.0.instructor.first_name', 'Peter');
    }

    #[Test]
    public function visitor_can_view_active_pool_occupancy(): void
    {
        $user = User::factory()->create();

        $activePool = Pool::create([
            'name' => 'Vonkajší bazén',
            'capacity' => 25,
            'water_temperature' => 24.5,
            'type' => 'outdoor',
            'is_active' => true,
        ]);

        Pool::create([
            'name' => 'Zatvorený bazén',
            'capacity' => 15,
            'water_temperature' => 28.0,
            'type' => 'indoor',
            'is_active' => false,
        ]);

        $ticketType = TicketType::create([
            'name' => 'Celodenný vstup',
            'price' => 12.00,
            'type' => 'single',
            'is_active' => true,
        ]);

        $ticket = Ticket::create([
            'user_id' => $user->id,
            'ticket_type_id' => $ticketType->id,
            'price_paid' => 12.00,
            'status' => 'valid',
        ]);

        Visit::create([
            'ticket_id' => $ticket->id,
            'pool_id' => $activePool->id,
            'recorded_by_id' => $user->id,
            'entered_at' => '11:00:00',
            'exited_at' => null,
        ]);

        $response = $this->getJson('/pools');

        $response->assertOk()
            ->assertJsonCount(1, 'pools')
            ->assertJsonPath('pools.0.name', 'Vonkajší bazén')
            ->assertJsonPath('pools.0.active_visits_count', 1)
            ->assertJsonPath('pools.0.available_spots', 24);
    }

    #[Test]
    public function visitor_can_view_pricelist_and_opening_hours(): void
    {
        TicketType::create([
            'name' => '2-hodinový vstup',
            'price' => 6.50,
            'duration_minutes' => 120,
            'type' => 'timed',
            'is_active' => true,
        ]);

        TicketType::create([
            'name' => 'Starý neaktívny lístok',
            'price' => 4.00,
            'type' => 'single',
            'is_active' => false,
        ]);

        $pool = Pool::create([
            'name' => 'Plavecký bazén',
            'capacity' => 50,
            'water_temperature' => 26.5,
            'type' => 'indoor',
            'is_active' => true,
        ]);

        OpeningHour::create([
            'pool_id' => $pool->id,
            'day_of_week' => 1,
            'open_from' => '08:00:00',
            'open_to' => '20:00:00',
        ]);

        $response = $this->getJson('/info');

        $response->assertOk()
            ->assertJsonCount(1, 'ticket_types')
            ->assertJsonPath('ticket_types.0.name', '2-hodinový vstup')
            ->assertJsonCount(1, 'pools')
            ->assertJsonPath('pools.0.opening_hours.0.open_from', '08:00:00');
    }
}
