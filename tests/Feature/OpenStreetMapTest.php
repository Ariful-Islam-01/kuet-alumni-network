<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class OpenStreetMapTest
 *
 * Feature tests verifying storing and updating latitude and longitude coordinates in events.
 *
 * @package Tests\Feature
 */
class OpenStreetMapTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test verified alumni can create an event with latitude and longitude.
     *
     * @return void
     */
    public function test_create_event_with_latitude_and_longitude(): void
    {
        $alumni = User::factory()->create([
            'role' => 'alumni',
            'status' => 'active',
            'is_verified' => true,
        ]);

        $response = $this->actingAs($alumni)->post(route('events.store'), [
            'title' => 'KUET Campus Reunion',
            'description' => 'Annual gathering of KUET alumni.',
            'venue' => 'KUET Campus, Khulna',
            'latitude' => 22.8998,
            'longitude' => 89.5024,
            'event_date' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'registration_deadline' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'capacity' => 100,
            'status' => 'Upcoming',
        ]);

        $response->assertRedirect(route('events.my'));

        $this->assertDatabaseHas('events', [
            'title' => 'KUET Campus Reunion',
            'venue' => 'KUET Campus, Khulna',
            'latitude' => 22.89980000,
            'longitude' => 89.50240000,
        ]);
    }

    /**
     * Test verified alumni can update an event with new latitude and longitude.
     *
     * @return void
     */
    public function test_update_event_latitude_and_longitude(): void
    {
        $alumni = User::factory()->create([
            'role' => 'alumni',
            'status' => 'active',
            'is_verified' => true,
        ]);

        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Initial Meetup',
            'description' => 'Initial Description',
            'venue' => 'Dhaka Club',
            'event_date' => now()->addDays(10),
            'registration_deadline' => now()->addDays(5),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($alumni)->patch(route('events.update', $event), [
            'title' => 'Initial Meetup Updated',
            'description' => 'Updated Description',
            'venue' => 'Pan Pacific Sonargaon, Dhaka',
            'latitude' => 23.7512,
            'longitude' => 90.3948,
            'event_date' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'registration_deadline' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        $response->assertRedirect(route('events.my'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'venue' => 'Pan Pacific Sonargaon, Dhaka',
            'latitude' => 23.75120000,
            'longitude' => 90.39480000,
        ]);
    }
}
