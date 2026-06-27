<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class EventRegistrationTest
 *
 * Feature tests for the Event Registration System.
 * Verifies role authorization boundaries, deadlines, capacities, duplicate prevention, and user dashboard listings.
 *
 * @package Tests\Feature
 */
class EventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify guest redirections.
     *
     * @return void
     */
    public function test_guests_cannot_access_registration_routes(): void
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

        $this->post(route('events.register', $event))->assertRedirect(route('login'));
        $this->get(route('registrations.my'))->assertRedirect(route('login'));
    }

    /**
     * Verify role-based registration permissions.
     *
     * @return void
     */
    public function test_role_authorization_for_registration(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $verifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $otherAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $event = Event::create([
            'user_id' => $verifiedAlumni->id,
            'title' => 'Event title',
            'description' => 'Description text.',
            'venue' => 'Main Hall',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        // 1. Student can register
        $response = $this->actingAs($student)->post(route('events.register', $event));
        $response->assertRedirect(route('events.show', $event));
        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'user_id' => $student->id,
        ]);

        // 2. Verified Alumni can register for other organizer's events
        $response = $this->actingAs($otherAlumni)->post(route('events.register', $event));
        $response->assertRedirect(route('events.show', $event));

        // 3. Organizer cannot register for own event
        $response = $this->actingAs($verifiedAlumni)->post(route('events.register', $event));
        $response->assertStatus(403);

        // 4. Admin cannot register
        $response = $this->actingAs($admin)->post(route('events.register', $event));
        $response->assertStatus(403);
    }

    /**
     * Verify business rule checks (capacity, deadline, status, duplicate prevention).
     *
     * @return void
     */
    public function test_registration_business_rules_enforcements(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $student2 = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Event status check (must be Upcoming)
        $completedEvent = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Completed Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Completed',
        ]);

        $response = $this->actingAs($student)->post(route('events.register', $completedEvent));
        $response->assertSessionHasErrors(['error']);

        // 2. Deadline check (must not be passed)
        $expiredEvent = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Expired Deadline Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->subDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($student)->post(route('events.register', $expiredEvent));
        $response->assertSessionHasErrors(['error']);

        // 3. Capacity limit check
        $fullEvent = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Full Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 1,
            'status' => 'Upcoming',
        ]);
        EventRegistration::create([
            'event_id' => $fullEvent->id,
            'user_id' => $student2->id,
        ]);

        $response = $this->actingAs($student)->post(route('events.register', $fullEvent));
        $response->assertSessionHasErrors(['error']);

        // 4. Duplicate registration prevention
        $openEvent = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Open Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);
        EventRegistration::create([
            'event_id' => $openEvent->id,
            'user_id' => $student->id,
        ]);

        $response = $this->actingAs($student)->post(route('events.register', $openEvent));
        $response->assertSessionHasErrors(['error']);
    }

    /**
     * Verify list order in my registrations dashboard.
     *
     * @return void
     */
    public function test_user_registrations_ordered_newest_first(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $event1 = Event::create([
            'user_id' => $alumni->id, 'title' => 'Event 1', 'description' => 'D', 'venue' => 'V',
            'event_date' => now()->addDays(2), 'registration_deadline' => now()->addDay(), 'capacity' => 10, 'status' => 'Upcoming',
        ]);

        $event2 = Event::create([
            'user_id' => $alumni->id, 'title' => 'Event 2', 'description' => 'D', 'venue' => 'V',
            'event_date' => now()->addDays(3), 'registration_deadline' => now()->addDays(2), 'capacity' => 10, 'status' => 'Upcoming',
        ]);

        $reg1 = EventRegistration::create(['event_id' => $event1->id, 'user_id' => $student->id]);
        $reg1->created_at = now()->subDays(2);
        $reg1->save();

        $reg2 = EventRegistration::create(['event_id' => $event2->id, 'user_id' => $student->id]);
        $reg2->created_at = now();
        $reg2->save();

        $response = $this->actingAs($student)->get(route('registrations.my'));
        $response->assertOk();
        $response->assertSeeInOrder(['Event 2', 'Event 1']);
    }
}
