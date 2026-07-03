<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Discussion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DiscussionCRUDTest
 *
 * Feature tests for Discussion CRUD, role validations, ownership overrides, and lists.
 *
 * @package Tests\Feature
 */
class DiscussionCRUDTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks.
     *
     * @return void
     */
    public function test_guests_cannot_access_discussion_routes(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $discussion = Discussion::create([
            'user_id' => $student->id,
            'category' => 'Programming',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Open',
        ]);

        $this->get(route('discussions.create'))->assertRedirect(route('login'));
        $this->post(route('discussions.store'))->assertRedirect(route('login'));
        $this->get(route('discussions.edit', $discussion))->assertRedirect(route('login'));
        $this->patch(route('discussions.update', $discussion))->assertRedirect(route('login'));
        $this->delete(route('discussions.destroy', $discussion))->assertRedirect(route('login'));
        $this->get(route('discussions.my'))->assertRedirect(route('login'));
    }

    /**
     * Test authorized CRUD for Student.
     *
     * @return void
     */
    public function test_student_can_manage_own_discussions(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $otherStudent = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // 1. Store
        $response = $this->actingAs($student)->post(route('discussions.store'), [
            'category' => 'Programming',
            'title' => 'PHP 8.2 discussion',
            'content' => 'What is new in PHP 8.2?',
            'status' => 'Open',
        ]);
        $response->assertRedirect(route('discussions.my'));

        $discussion = Discussion::where('title', 'PHP 8.2 discussion')->first();
        $this->assertNotNull($discussion);

        // 2. Can edit own discussion
        $this->actingAs($student)->get(route('discussions.edit', $discussion))->assertOk();

        // 3. Update
        $response = $this->actingAs($student)->patch(route('discussions.update', $discussion), [
            'category' => 'Career',
            'title' => 'PHP 8.2 discussion updated',
            'content' => 'What is new in PHP 8.2?',
            'status' => 'Closed',
        ]);
        $response->assertRedirect(route('discussions.my'));
        $this->assertEquals('PHP 8.2 discussion updated', $discussion->fresh()->title);
        $this->assertEquals('Career', $discussion->fresh()->category);
        $this->assertEquals('Closed', $discussion->fresh()->status);

        // 4. Cannot edit other user's discussion
        $this->actingAs($otherStudent)->get(route('discussions.edit', $discussion))->assertStatus(403);
        $this->actingAs($otherStudent)->patch(route('discussions.update', $discussion), ['title' => 'Hacked'])->assertStatus(403);
        $this->actingAs($otherStudent)->delete(route('discussions.destroy', $discussion))->assertStatus(403);

        // 5. Delete own discussion
        $response = $this->actingAs($student)->delete(route('discussions.destroy', $discussion));
        $response->assertRedirect(route('discussions.my'));
        $this->assertDatabaseMissing('discussions', ['id' => $discussion->id]);
    }

    /**
     * Test authorized CRUD for Verified Alumni.
     *
     * @return void
     */
    public function test_verified_alumni_can_manage_own_discussions(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $otherAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Store
        $response = $this->actingAs($alumni)->post(route('discussions.store'), [
            'category' => 'Higher Studies',
            'title' => 'MS in USA tips',
            'content' => 'Sharing study tips.',
            'status' => 'Open',
        ]);
        $response->assertRedirect(route('discussions.my'));

        $discussion = Discussion::where('title', 'MS in USA tips')->first();
        $this->assertNotNull($discussion);

        // 2. Can edit own discussion
        $this->actingAs($alumni)->get(route('discussions.edit', $discussion))->assertOk();

        // 3. Update
        $response = $this->actingAs($alumni)->patch(route('discussions.update', $discussion), [
            'category' => 'Higher Studies',
            'title' => 'MS in USA tips updated',
            'content' => 'Sharing study tips.',
            'status' => 'Open',
        ]);
        $response->assertRedirect(route('discussions.my'));
        $this->assertEquals('MS in USA tips updated', $discussion->fresh()->title);

        // 4. Cannot edit other user's discussion
        $this->actingAs($otherAlumni)->get(route('discussions.edit', $discussion))->assertStatus(403);

        // 5. Delete own discussion
        $response = $this->actingAs($alumni)->delete(route('discussions.destroy', $discussion));
        $response->assertRedirect(route('discussions.my'));
        $this->assertDatabaseMissing('discussions', ['id' => $discussion->id]);
    }

    /**
     * Test validations.
     *
     * @return void
     */
    public function test_discussion_validations(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // 1. Invalid Category
        $response = $this->actingAs($student)->post(route('discussions.store'), [
            'category' => 'Invalid Category',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Open',
        ]);
        $response->assertSessionHasErrors(['category']);

        // 2. Invalid Status
        $response = $this->actingAs($student)->post(route('discussions.store'), [
            'category' => 'Programming',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Invalid Status',
        ]);
        $response->assertSessionHasErrors(['status']);

        // 3. Missing fields
        $response = $this->actingAs($student)->post(route('discussions.store'), []);
        $response->assertSessionHasErrors(['title', 'content', 'category', 'status']);
    }

    /**
     * Test My Discussions lists only own discussions, newest first.
     *
     * @return void
     */
    public function test_my_discussions_lists_only_own_discussions_newest_first(): void
    {
        $user1 = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $user2 = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $disc1 = Discussion::create([
            'user_id' => $user1->id,
            'category' => 'Programming',
            'title' => 'Topic 1 by User 1',
            'content' => 'Body',
            'status' => 'Open',
        ]);
        $disc1->created_at = now()->subDays(2);
        $disc1->save();

        $disc2 = Discussion::create([
            'user_id' => $user1->id,
            'category' => 'Career',
            'title' => 'Topic 2 by User 1',
            'content' => 'Body',
            'status' => 'Open',
        ]);
        $disc2->created_at = now();
        $disc2->save();

        $otherDisc = Discussion::create([
            'user_id' => $user2->id,
            'category' => 'Programming',
            'title' => 'Topic by User 2',
            'content' => 'Body',
            'status' => 'Open',
        ]);

        $response = $this->actingAs($user1)->get(route('discussions.my'));
        $response->assertOk();
        $response->assertSee('Topic 1 by User 1');
        $response->assertSee('Topic 2 by User 1');
        $response->assertDontSee('Topic by User 2');
        $response->assertSeeInOrder(['Topic 2 by User 1', 'Topic 1 by User 1']);
    }
}
