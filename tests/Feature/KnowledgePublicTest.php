<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KnowledgePost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class KnowledgePublicTest
 *
 * Feature tests for the Public Knowledge Hub listing and details views.
 * Verifies post visibility limits, category filters, and guest security boundaries.
 *
 * @package Tests\Feature
 */
class KnowledgePublicTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks.
     *
     * @return void
     */
    public function test_guests_cannot_view_public_listing_or_details(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $post = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Article Title',
            'content' => 'Content body.',
            'status' => 'Published',
        ]);

        $this->get(route('knowledge.index'))->assertRedirect(route('login'));
        $this->get(route('knowledge.show', $post))->assertRedirect(route('login'));
    }

    /**
     * Test published post listing visibility logic.
     *
     * @return void
     */
    public function test_public_hub_only_displays_published_posts(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Visible Published Post',
            'content' => 'This body is visible.',
            'status' => 'Published',
        ]);

        KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Interview',
            'title' => 'Hidden Draft Post',
            'content' => 'This body is hidden.',
            'status' => 'Draft',
        ]);

        KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Success Story',
            'title' => 'Hidden Archived Post',
            'content' => 'This body is hidden.',
            'status' => 'Archived',
        ]);

        $response = $this->actingAs($student)->get(route('knowledge.index'));
        $response->assertOk();
        $response->assertSee('Visible Published Post');
        $response->assertDontSee('Hidden Draft Post');
        $response->assertDontSee('Hidden Archived Post');
    }

    /**
     * Test details page access restrictions.
     *
     * @return void
     */
    public function test_non_published_posts_inaccessible_by_details_routes(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $draftPost = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Draft post',
            'content' => 'Content.',
            'status' => 'Draft',
        ]);

        $archivedPost = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Archived post',
            'content' => 'Content.',
            'status' => 'Archived',
        ]);

        $this->actingAs($student)->get(route('knowledge.show', $draftPost))->assertStatus(403);
        $this->actingAs($student)->get(route('knowledge.show', $archivedPost))->assertStatus(403);
    }

    /**
     * Test category filter parameter.
     *
     * @return void
     */
    public function test_category_filters_work_correctly(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        KnowledgePost::create([
            'user_id' => $alumni->id, 'category' => 'Career',
            'title' => 'Career Guidance Guide', 'content' => 'Body', 'status' => 'Published',
        ]);

        KnowledgePost::create([
            'user_id' => $alumni->id, 'category' => 'Interview',
            'title' => 'Google Interview Tips', 'content' => 'Body', 'status' => 'Published',
        ]);

        // Filter by Career
        $response = $this->actingAs($student)->get(route('knowledge.index', ['category' => 'Career']));
        $response->assertOk();
        $response->assertSee('Career Guidance Guide');
        $response->assertDontSee('Google Interview Tips');

        // Filter by Interview
        $response = $this->actingAs($student)->get(route('knowledge.index', ['category' => 'Interview']));
        $response->assertOk();
        $response->assertDontSee('Career Guidance Guide');
        $response->assertSee('Google Interview Tips');
    }

    /**
     * Test empty state display.
     *
     * @return void
     */
    public function test_empty_listing_message_displays(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->actingAs($student)->get(route('knowledge.index'));
        $response->assertOk();
        $response->assertSee('No knowledge posts found.');
    }
}
