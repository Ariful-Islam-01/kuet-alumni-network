<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class NotificationTest
 *
 * Feature tests for notification CRUD foundation, routes, and security limits.
 *
 * @package Tests\Feature
 */
class NotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks for notification index and post actions.
     *
     * @return void
     */
    public function test_guests_cannot_access_notification_routes(): void
    {
        $this->get('/notifications')->assertRedirect(route('login'));
        $this->post('/notifications/read-all')->assertRedirect(route('login'));
    }

    /**
     * Test notification index displays only notifications belonging to the logged-in user.
     *
     * @return void
     */
    public function test_user_can_only_view_own_notifications(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // Create notification for user1
        $notif1 = Notification::create([
            'user_id' => $user1->id,
            'title' => 'Job Post Approved',
            'message' => 'Your job post has been approved.',
            'type' => 'info',
            'is_read' => false,
        ]);

        // Create notification for user2
        $notif2 = Notification::create([
            'user_id' => $user2->id,
            'title' => 'New Discussion Reply',
            'message' => 'Someone replied to your post.',
            'type' => 'info',
            'is_read' => false,
        ]);

        // Hitting notifications as user1
        $response = $this->actingAs($user1)->get('/notifications');
        $response->assertOk();
        $response->assertSee('Job Post Approved');
        $response->assertDontSee('New Discussion Reply');
    }

    /**
     * Test marking a single notification as read updates its status and restricts other user actions.
     *
     * @return void
     */
    public function test_user_can_mark_own_notification_as_read(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $notif = Notification::create([
            'user_id' => $user1->id,
            'title' => 'Mentorship Request',
            'message' => 'A student requested mentorship.',
            'type' => 'warning',
            'is_read' => false,
        ]);

        // Hitting read action as user2 should abort with 403
        $this->actingAs($user2)->post(route('notifications.read', $notif))
            ->assertStatus(403);

        $this->assertFalse($notif->fresh()->is_read);

        // Hitting read action as user1 should succeed
        $this->actingAs($user1)->post(route('notifications.read', $notif))
            ->assertRedirect();

        $this->assertTrue($notif->fresh()->is_read);
    }

    /**
     * Test marking all notifications as read updates all unread notifications of the user.
     *
     * @return void
     */
    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $notif1 = Notification::create([
            'user_id' => $user1->id,
            'title' => 'Notif 1',
            'message' => 'Message 1',
            'type' => 'info',
            'is_read' => false,
        ]);

        $notif2 = Notification::create([
            'user_id' => $user1->id,
            'title' => 'Notif 2',
            'message' => 'Message 2',
            'type' => 'info',
            'is_read' => false,
        ]);

        $notifOther = Notification::create([
            'user_id' => $user2->id,
            'title' => 'Other Notif',
            'message' => 'Other Message',
            'type' => 'info',
            'is_read' => false,
        ]);

        // Hitting read-all as user1
        $this->actingAs($user1)->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertTrue($notif1->fresh()->is_read);
        $this->assertTrue($notif2->fresh()->is_read);
        $this->assertFalse($notifOther->fresh()->is_read);
    }

    /**
     * Test navigation displays notification link and unread badge count correctly.
     *
     * @return void
     */
    public function test_navigation_displays_notifications_link_and_unread_count(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // 1. Initially no notifications -> link exists, badge does not exist or empty state on index page
        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertSee('Notifications');
        
        // Check index page empty state
        $responseIndex = $this->actingAs($user)->get(route('notifications.index'));
        $responseIndex->assertSee('No notifications available.');

        // 2. Add unread notifications
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Title 1',
            'message' => 'Message 1',
            'type' => 'info',
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Title 2',
            'message' => 'Message 2',
            'type' => 'info',
            'is_read' => false,
        ]);

        $responseWithNotifs = $this->actingAs($user)->get(route('dashboard'));
        $responseWithNotifs->assertSee('Notifications');
        $responseWithNotifs->assertSee('2');
    }
}
