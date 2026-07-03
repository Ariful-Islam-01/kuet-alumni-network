<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DiscussionAdminTest
 *
 * Feature tests for Discussion admin moderation, replies management, status toggles, and controls.
 *
 * @package Tests\Feature
 */
class DiscussionAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks for admin routes.
     *
     * @return void
     */
    public function test_guests_cannot_access_admin_routes(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $discussion = Discussion::create([
            'user_id' => $student->id,
            'category' => 'General',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Open',
        ]);

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $student->id,
            'content' => 'Reply content.',
        ]);

        $this->get(route('admin.discussions.index'))->assertRedirect(route('login'));
        $this->get(route('admin.discussions.edit', $discussion))->assertRedirect(route('login'));
        $this->patch(route('admin.discussions.status', $discussion))->assertRedirect(route('login'));
        $this->get(route('admin.replies.index'))->assertRedirect(route('login'));
        $this->delete(route('admin.replies.destroy', $reply))->assertRedirect(route('login'));
    }

    /**
     * Test student and alumni role authorization restrictions on admin endpoints.
     *
     * @return void
     */
    public function test_students_and_alumni_denied_admin_routes(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $discussion = Discussion::create([
            'user_id' => $alumni->id,
            'category' => 'General',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Open',
        ]);

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $student->id,
            'content' => 'Reply content.',
        ]);

        // Student denied
        $this->actingAs($student)->get(route('admin.discussions.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.discussions.edit', $discussion))->assertStatus(403);
        $this->actingAs($student)->patch(route('admin.discussions.status', $discussion), ['status' => 'Closed'])->assertStatus(403);
        $this->actingAs($student)->get(route('admin.replies.index'))->assertStatus(403);
        $this->actingAs($student)->delete(route('admin.replies.destroy', $reply))->assertStatus(403);

        // Alumni denied
        $this->actingAs($alumni)->get(route('admin.discussions.index'))->assertStatus(403);
        $this->actingAs($alumni)->get(route('admin.discussions.edit', $discussion))->assertStatus(403);
        $this->actingAs($alumni)->patch(route('admin.discussions.status', $discussion), ['status' => 'Closed'])->assertStatus(403);
        $this->actingAs($alumni)->get(route('admin.replies.index'))->assertStatus(403);
        $this->actingAs($alumni)->delete(route('admin.replies.destroy', $reply))->assertStatus(403);
    }

    /**
     * Test complete Admin controls: viewing lists, editing, deleting, and status changes.
     *
     * @return void
     */
    public function test_admin_has_full_moderation_control(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $discussion = Discussion::create([
            'user_id' => $student->id,
            'category' => 'Programming',
            'title' => 'Student Discussion Thread',
            'content' => 'Need help with programming.',
            'status' => 'Open',
        ]);

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $student->id,
            'content' => 'Student response content.',
        ]);

        // 1. Admin Index Listings
        $this->actingAs($admin)->get(route('admin.discussions.index'))
            ->assertOk()
            ->assertSee('Student Discussion Thread');

        $this->actingAs($admin)->get(route('admin.replies.index'))
            ->assertOk()
            ->assertSee('Student response content.');

        // 2. Admin edit, update discussion
        $this->actingAs($admin)->get(route('admin.discussions.edit', $discussion))->assertOk();
        $response = $this->actingAs($admin)->patch(route('discussions.update', $discussion), [
            'category' => 'Programming',
            'title' => 'Updated by Admin',
            'content' => 'Need help with programming.',
            'status' => 'Open',
        ]);
        $response->assertRedirect(route('admin.discussions.index'));
        $this->assertEquals('Updated by Admin', $discussion->fresh()->title);

        // 3. Status toggling
        $response = $this->actingAs($admin)->patch(route('admin.discussions.status', $discussion), [
            'status' => 'Closed',
        ]);
        $response->assertRedirect();
        $this->assertEquals('Closed', $discussion->fresh()->status);

        // 4. Closed status blocks replies
        $response = $this->actingAs($student)->post(route('replies.store', $discussion), [
            'content' => 'Trying to reply to a closed thread.',
        ]);
        $response->assertStatus(403);

        // 5. Admin delete reply
        $response = $this->actingAs($admin)->delete(route('admin.replies.destroy', $reply));
        $response->assertRedirect(route('admin.replies.index'));
        $this->assertDatabaseMissing('discussion_replies', ['id' => $reply->id]);

        // 6. Admin delete discussion
        $response = $this->actingAs($admin)->delete(route('discussions.destroy', $discussion));
        $response->assertRedirect(route('admin.discussions.index'));
        $this->assertDatabaseMissing('discussions', ['id' => $discussion->id]);
    }
}
