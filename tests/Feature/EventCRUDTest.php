<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class EventCRUDTest
 *
 * Feature tests for the Event CRUD & Public Listings.
 * Verifies role boundaries, file uploads, clean replacement and delete deletions, and public upcoming filter.
 *
 * @package Tests\Feature
 */
class EventCRUDTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection bounds.
     *
     * @return void
     */
    public function test_guests_cannot_access_event_routes(): void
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

        $this->get(route('events.index'))->assertRedirect(route('login'));
        $this->get(route('events.create'))->assertRedirect(route('login'));
        $this->post(route('events.store'))->assertRedirect(route('login'));
        $this->get(route('events.show', $event))->assertRedirect(route('login'));
        $this->get(route('events.edit', $event))->assertRedirect(route('login'));
        $this->patch(route('events.update', $event))->assertRedirect(route('login'));
        $this->delete(route('events.destroy', $event))->assertRedirect(route('login'));
        $this->get(route('events.my'))->assertRedirect(route('login'));
    }

    /**
     * Test role-based boundaries. Students cannot create, edit, update, or delete.
     *
     * @return void
     */
    public function test_student_cannot_manage_events(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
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

        $this->actingAs($student)->get(route('events.create'))->assertStatus(403);
        $this->actingAs($student)->post(route('events.store'), [])->assertStatus(403);
        $this->actingAs($student)->get(route('events.edit', $event))->assertStatus(403);
        $this->actingAs($student)->patch(route('events.update', $event), [])->assertStatus(403);
        $this->actingAs($student)->delete(route('events.destroy', $event))->assertStatus(403);
        $this->actingAs($student)->get(route('events.my'))->assertStatus(403);
    }

    /**
     * Test verified alumni event operations.
     *
     * @return void
     */
    public function test_verified_alumni_can_manage_own_events(): void
    {
        Storage::fake('public');

        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $otherAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Store
        $banner = UploadedFile::fake()->create('banner.jpg', 100, 'image/jpeg');
        $response = $this->actingAs($alumni)->post(route('events.store'), [
            'title' => 'Reunion',
            'description' => 'KUET Reunion 2026 description.',
            'venue' => 'KUET Campus',
            'event_date' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'registration_deadline' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'capacity' => 150,
            'status' => 'Upcoming',
            'banner_image' => $banner,
        ]);
        $response->assertRedirect(route('events.my'));

        $event = Event::where('title', 'Reunion')->first();
        $this->assertNotNull($event);
        $this->assertNotNull($event->banner_image);
        Storage::disk('public')->assertExists($event->banner_image);

        // 2. Can edit own event
        $this->actingAs($alumni)->get(route('events.edit', $event))->assertOk();

        // 3. Update (with banner replace)
        $newBanner = UploadedFile::fake()->create('new-banner.png', 100, 'image/png');
        $oldPath = $event->banner_image;

        $response = $this->actingAs($alumni)->patch(route('events.update', $event), [
            'title' => 'Reunion Updated',
            'description' => 'KUET Reunion 2026 description.',
            'venue' => 'KUET Campus Main Hall',
            'event_date' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'registration_deadline' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'capacity' => 200,
            'status' => 'Upcoming',
            'banner_image' => $newBanner,
        ]);
        $response->assertRedirect(route('events.my'));
        $this->assertEquals('Reunion Updated', $event->fresh()->title);
        $this->assertNotEquals($oldPath, $event->fresh()->banner_image);

        // Old file deleted, new file exists
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($event->fresh()->banner_image);

        // 4. Cannot edit other alumni's event
        $this->actingAs($otherAlumni)->get(route('events.edit', $event))->assertStatus(403);
        $this->actingAs($otherAlumni)->patch(route('events.update', $event), ['title' => 'Hacked'])->assertStatus(403);
        $this->actingAs($otherAlumni)->delete(route('events.destroy', $event))->assertStatus(403);

        // 5. Delete own event (deletes banner file too)
        $pathToDelete = $event->fresh()->banner_image;
        $response = $this->actingAs($alumni)->delete(route('events.destroy', $event));
        $response->assertRedirect(route('events.my'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        Storage::disk('public')->assertMissing($pathToDelete);
    }

    /**
     * Test admin role management override.
     *
     * @return void
     */
    public function test_admin_can_manage_all_events(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Alumni Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $this->actingAs($admin)->get(route('events.edit', $event))->assertOk();
        
        $this->actingAs($admin)->patch(route('events.update', $event), [
            'title' => 'Admin Updated',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'registration_deadline' => now()->addDay()->format('Y-m-d H:i:s'),
            'capacity' => 10,
            'status' => 'Upcoming',
        ])->assertRedirect(route('events.my'));

        $this->actingAs($admin)->delete(route('events.destroy', $event))->assertRedirect(route('events.my'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    /**
     * Test validation boundaries.
     *
     * @return void
     */
    public function test_event_validations(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Date must be future
        $response = $this->actingAs($alumni)->post(route('events.store'), [
            'title' => 'Reunion',
            'description' => 'KUET Reunion 2026 description.',
            'venue' => 'KUET Campus',
            'event_date' => now()->subDay()->format('Y-m-d H:i:s'),
            'registration_deadline' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'capacity' => 150,
            'status' => 'Upcoming',
        ]);
        $response->assertSessionHasErrors(['event_date']);

        // 2. Deadline must be before event date
        $response = $this->actingAs($alumni)->post(route('events.store'), [
            'title' => 'Reunion',
            'description' => 'KUET Reunion 2026 description.',
            'venue' => 'KUET Campus',
            'event_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'registration_deadline' => now()->addDays(3)->format('Y-m-d H:i:s'),
            'capacity' => 150,
            'status' => 'Upcoming',
        ]);
        $response->assertSessionHasErrors(['registration_deadline']);

        // 3. Status must match
        $response = $this->actingAs($alumni)->post(route('events.store'), [
            'title' => 'Reunion',
            'description' => 'KUET Reunion 2026 description.',
            'venue' => 'KUET Campus',
            'event_date' => now()->addDays(5)->format('Y-m-d H:i:s'),
            'registration_deadline' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'capacity' => 150,
            'status' => 'Draft',
        ]);
        $response->assertSessionHasErrors(['status']);
    }

    /**
     * Test index displays only Upcoming events.
     *
     * @return void
     */
    public function test_listings_only_displays_upcoming_events(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        Event::create([
            'user_id' => $alumni->id,
            'title' => 'Upcoming Reunion Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        Event::create([
            'user_id' => $alumni->id,
            'title' => 'Completed Reunion Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Completed',
        ]);

        Event::create([
            'user_id' => $alumni->id,
            'title' => 'Cancelled Reunion Event',
            'description' => 'Desc',
            'venue' => 'Venue',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Cancelled',
        ]);

        $response = $this->actingAs($student)->get(route('events.index'));
        $response->assertOk();
        $response->assertSee('Upcoming Reunion Event');
        $response->assertDontSee('Completed Reunion Event');
        $response->assertDontSee('Cancelled Reunion Event');
    }
}
