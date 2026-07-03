<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DiscussionReplyTest
 *
 * Feature tests for Discussion replies, thread status bounds, and owner modifications.
 *
 * @package Tests\Feature
 */
class DiscussionReplyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public accessibility for guest users.
     *
     * @return void
     */
    public function test_guests_can_view_discussions_but_cannot_reply(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $discussion = Discussion::create([
            'user_id' => $alumni->id,
            'category' => 'Programming',
            'title' => 'Sample Thread',
            'content' => 'Sample content.',
            'status' => 'Open',
        ]);

        // Guests can access index & show
        $this->get(route('discussions.index'))->assertOk();
        $this->get(route('discussions.show', $discussion))->assertOk();

        // Guests cannot store reply
        $response = $this->post(route('replies.store', $discussion), ['content' => 'My reply.']);
        $response->assertRedirect(route('login'));
    }

    /**
     * Test reply creation inside open and closed discussion threads.
     *
     * @return void
     */
    public function test_user_can_reply_to_open_discussion_but_not_closed(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $openDiscussion = Discussion::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Open Career Advice',
            'content' => 'Seek advice.',
            'status' => 'Open',
        ]);

        $closedDiscussion = Discussion::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Closed Career Advice',
            'content' => 'Seek advice.',
            'status' => 'Closed',
        ]);

        // 1. Reply to Open
        $response = $this->actingAs($student)->post(route('replies.store', $openDiscussion), [
            'content' => 'This is my career advice response.',
        ]);
        $response->assertRedirect(route('discussions.show', $openDiscussion));
        $this->assertDatabaseHas('discussion_replies', [
            'discussion_id' => $openDiscussion->id,
            'user_id' => $student->id,
            'content' => 'This is my career advice response.',
        ]);

        // 2. Reply to Closed
        $response = $this->actingAs($student)->post(route('replies.store', $closedDiscussion), [
            'content' => 'This is blocked.',
        ]);
        $response->assertStatus(403);
    }

    /**
     * Test reply edit, update, delete own replies.
     *
     * @return void
     */
    public function test_user_can_modify_only_own_replies(): void
    {
        $student1 = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $student2 = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $discussion = Discussion::create([
            'user_id' => $alumni->id,
            'category' => 'General',
            'title' => 'General Thread',
            'content' => 'Description.',
            'status' => 'Open',
        ]);

        $reply1 = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $student1->id,
            'content' => 'Original reply content.',
        ]);

        // Student 1 can edit own reply
        $this->actingAs($student1)->get(route('replies.edit', $reply1))->assertOk();

        // Student 1 can update own reply
        $response = $this->actingAs($student1)->patch(route('replies.update', $reply1), [
            'content' => 'Updated reply content.',
        ]);
        $response->assertRedirect(route('discussions.show', $discussion));
        $this->assertEquals('Updated reply content.', $reply1->fresh()->content);

        // Student 2 blocked from editing/updating/deleting Student 1 reply
        $this->actingAs($student2)->get(route('replies.edit', $reply1))->assertStatus(403);
        $this->actingAs($student2)->patch(route('replies.update', $reply1), ['content' => 'Hacked.'])->assertStatus(403);
        $this->actingAs($student2)->delete(route('replies.destroy', $reply1))->assertStatus(403);

        // Student 1 can delete own reply
        $response = $this->actingAs($student1)->delete(route('replies.destroy', $reply1));
        $response->assertRedirect(route('discussions.show', $discussion));
        $this->assertDatabaseMissing('discussion_replies', ['id' => $reply1->id]);
    }
}
