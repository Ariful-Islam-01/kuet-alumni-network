<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class EventParticipantManagementTest
 *
 * Feature tests for Event Participant Management.
 * Verifies role boundaries, organizer ownership enforcements, summary calculations, and empty states.
 *
 * @package Tests\Feature
 */
class EventParticipantManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify guests are redirected.
     *
     * @return void
     */
    public function test_guests_cannot_access_participants_list(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Title',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $this->get(route('events.participants', $event))->assertRedirect(route('login'));
    }

    /**
     * Verify role boundaries: Students and unverified alumni are blocked.
     *
     * @return void
     */
    public function test_student_and_unverified_alumni_blocked_from_participants(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $unverifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        
        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Title',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $this->actingAs($student)->get(route('events.participants', $event))->assertStatus(403);
        $this->actingAs($unverifiedAlumni)->get(route('events.participants', $event))->assertStatus(403);
    }

    /**
     * Verify verified alumni can see own participants, but blocked from other organizer's participants.
     *
     * @return void
     */
    public function test_organizer_boundaries_enforcements(): void
    {
        $alumni1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $event = Event::create([
            'user_id' => $alumni1->id,
            'title' => 'Alumni 1 Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        // Eager create profile to avoid display issues in view
        Profile::create(['user_id' => $alumni1->id]);

        // Owner can access
        $this->actingAs($alumni1)->get(route('events.participants', $event))->assertOk();

        // Other organizer blocked
        $this->actingAs($alumni2)->get(route('events.participants', $event))->assertStatus(403);
    }

    /**
     * Verify administrator can view all participants list.
     *
     * @return void
     */
    public function test_admin_can_view_all_event_participants(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Title',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $this->actingAs($admin)->get(route('events.participants', $event))->assertOk();
    }

    /**
     * Verify participants summary card math metrics.
     *
     * @return void
     */
    public function test_participants_summary_card_math_and_empty_states(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student1 = User::factory()->create(['name' => 'John Student', 'email' => 'john@stud.com', 'role' => User::ROLE_STUDENT]);
        $student2 = User::factory()->create(['name' => 'Jane Student', 'email' => 'jane@stud.com', 'role' => User::ROLE_STUDENT]);

        Profile::create(['user_id' => $student1->id, 'department' => 'CSE', 'batch' => '17']);
        Profile::create(['user_id' => $student2->id, 'department' => 'EEE', 'batch' => '18']);

        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Title',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        // 1. Assert Empty State initially
        $response = $this->actingAs($alumni)->get(route('events.participants', $event));
        $response->assertOk();
        $response->assertSee('No participants registered.');

        // 2. Add Registrations and assert summary
        EventRegistration::create(['event_id' => $event->id, 'user_id' => $student1->id]);
        EventRegistration::create(['event_id' => $event->id, 'user_id' => $student2->id]);

        $response = $this->actingAs($alumni)->get(route('events.participants', $event));
        $response->assertOk();
        $response->assertDontSee('No participants registered.');

        // Summary details
        $response->assertSee('John Student');
        $response->assertSee('CSE');
        $response->assertSee('17');
        $response->assertSee('Jane Student');
        $response->assertSee('EEE');
        $response->assertSee('18');

        // Math metrics: registrations, capacity, remaining
        // Total Registrations: 2
        // Capacity: 50
        // Remaining seats: 48
        $response->assertSeeInOrder([
            'Total Registrations',
            '2',
            'Capacity',
            '50',
            'Remaining Seats',
            '48',
        ]);
    }
}
