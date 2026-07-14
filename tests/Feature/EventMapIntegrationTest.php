<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class EventMapIntegrationTest
 *
 * Feature tests verifying map preview rendering, details map rendering, OpenStreetMap links, and missing coordinate fallback banner.
 *
 * @package Tests\Feature
 */
class EventMapIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test create event view renders map preview element.
     *
     * @return void
     */
    public function test_create_event_view_renders_map_preview(): void
    {
        $alumni = User::factory()->create(['role' => 'alumni', 'status' => 'active', 'is_verified' => true]);

        $response = $this->actingAs($alumni)->get(route('events.create'));

        $response->assertOk()
            ->assertSee('id="address_search"', false)
            ->assertSee('id="event-map-preview"', false)
            ->assertSee('id="search-location-btn"', false);
    }

    /**
     * Test edit event view renders map preview element and saved coordinates.
     *
     * @return void
     */
    public function test_edit_event_view_renders_map_preview_with_coordinates(): void
    {
        $alumni = User::factory()->create(['role' => 'alumni', 'status' => 'active', 'is_verified' => true]);

        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Sample Event',
            'description' => 'Description',
            'venue' => 'KUET Campus',
            'latitude' => 22.8998,
            'longitude' => 89.5024,
            'event_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($alumni)->get(route('events.edit', $event));

        $response->assertOk()
            ->assertSee('id="address_search"', false)
            ->assertSee('id="event-map-preview"', false)
            ->assertSee('22.8998')
            ->assertSee('89.5024');
    }

    /**
     * Test event details view renders map container and Open in OpenStreetMap link when coordinates exist.
     *
     * @return void
     */
    public function test_event_details_view_renders_map_and_openstreetmap_link(): void
    {
        $user = User::factory()->create();
        $organizer = User::factory()->create(['role' => 'alumni', 'status' => 'active', 'is_verified' => true]);

        $event = Event::create([
            'user_id' => $organizer->id,
            'title' => 'Mapped Event',
            'description' => 'Description',
            'venue' => 'Khulna City Center',
            'latitude' => 22.8157,
            'longitude' => 89.5687,
            'event_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($user)->get(route('events.show', $event));

        $response->assertOk()
            ->assertSee('id="event-details-map"', false)
            ->assertSee('Open in OpenStreetMap')
            ->assertSee('https://www.openstreetmap.org/?mlat=22.8157&amp;mlon=89.5687#map=16/22.8157/89.5687', false);
    }

    /**
     * Test event details view renders fallback banner when coordinates are missing.
     *
     * @return void
     */
    public function test_event_details_view_renders_fallback_when_coordinates_missing(): void
    {
        $user = User::factory()->create();
        $organizer = User::factory()->create(['role' => 'alumni', 'status' => 'active', 'is_verified' => true]);

        $event = Event::create([
            'user_id' => $organizer->id,
            'title' => 'Unmapped Event',
            'description' => 'Description',
            'venue' => 'Unknown Location',
            'latitude' => null,
            'longitude' => null,
            'event_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($user)->get(route('events.show', $event));

        $response->assertOk()
            ->assertDontSee('id="event-details-map"', false)
            ->assertSee('Location map unavailable.');
    }
}
