<?php

namespace Tests\Feature;

use App\Models\Discussion;
use App\Models\Event;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class InteractiveAjaxTest
 *
 * Feature tests verifying AJAX responses for notification mark as read, mark all, live badge, discussion replies, and event registrations.
 *
 * @package Tests\Feature
 */
class InteractiveAjaxTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test notification mark as read returns JSON with unread count.
     *
     * @return void
     */
    public function test_notification_mark_as_read_ajax(): void
    {
        $user = User::factory()->create();
        $notification = Notification::send($user->id, 'Test Title', 'Test Message', 'info');

        $response = $this->actingAs($user)
            ->postJson(route('notifications.read', $notification));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'unread_count' => 0,
            ]);

        $this->assertTrue($notification->fresh()->is_read);
    }

    /**
     * Test mark all notifications as read returns JSON.
     *
     * @return void
     */
    public function test_mark_all_notifications_as_read_ajax(): void
    {
        $user = User::factory()->create();
        Notification::send($user->id, 'Test 1', 'Msg 1', 'info');
        Notification::send($user->id, 'Test 2', 'Msg 2', 'info');

        $response = $this->actingAs($user)
            ->postJson(route('notifications.read-all'));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'unread_count' => 0,
            ]);

        $this->assertEquals(0, $user->notifications()->where('is_read', false)->count());
    }

    /**
     * Test discussion reply store via JSON request.
     *
     * @return void
     */
    public function test_discussion_reply_submission_ajax(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $discussion = Discussion::create([
            'user_id' => $user->id,
            'title' => 'Open Topic',
            'content' => 'Sample body content.',
            'category' => 'General',
            'status' => 'Open',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('replies.store', $discussion), [
                'content' => 'This is a test AJAX reply.',
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('discussion_replies', [
            'discussion_id' => $discussion->id,
            'user_id' => $user->id,
            'content' => 'This is a test AJAX reply.',
        ]);
    }

    /**
     * Test discussion reply validation error via JSON request.
     *
     * @return void
     */
    public function test_discussion_reply_validation_error_ajax(): void
    {
        $user = User::factory()->create(['role' => 'student']);
        $discussion = Discussion::create([
            'user_id' => $user->id,
            'title' => 'Open Topic',
            'content' => 'Sample body content.',
            'category' => 'General',
            'status' => 'Open',
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('replies.store', $discussion), [
                'content' => '',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['content']);
    }

    /**
     * Test event registration submission via JSON request.
     *
     * @return void
     */
    public function test_event_registration_ajax(): void
    {
        $organizer = User::factory()->create(['role' => 'alumni', 'status' => 'active', 'is_verified' => true]);
        $student = User::factory()->create(['role' => 'student']);

        $event = Event::create([
            'user_id' => $organizer->id,
            'title' => 'Tech Meetup',
            'description' => 'Event Description',
            'venue' => 'Auditorium',
            'event_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(3),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($student)
            ->postJson(route('events.register', $event));

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'user_id' => $student->id,
        ]);
    }
}
