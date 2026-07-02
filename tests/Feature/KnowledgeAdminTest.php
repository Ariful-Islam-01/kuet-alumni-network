<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KnowledgePost;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class KnowledgeAdminTest
 *
 * Feature tests for Admin Knowledge Management.
 * Verifies admin dashboard lists all posts, edit capabilities, override permissions, and role protection bounds.
 *
 * @package Tests\Feature
 */
class KnowledgeAdminTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks.
     *
     * @return void
     */
    public function test_guests_cannot_access_admin_knowledge_routes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $post = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Published',
        ]);

        $this->get(route('admin.knowledge.index'))->assertRedirect(route('login'));
        $this->get(route('admin.knowledge.edit', $post))->assertRedirect(route('login'));
    }

    /**
     * Test student is blocked.
     *
     * @return void
     */
    public function test_student_cannot_access_admin_knowledge_routes(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $post = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Published',
        ]);

        $this->actingAs($student)->get(route('admin.knowledge.index'))->assertStatus(403);
        $this->actingAs($student)->get(route('admin.knowledge.edit', $post))->assertStatus(403);
    }

    /**
     * Test verified alumni cannot access admin routes.
     *
     * @return void
     */
    public function test_verified_alumni_blocked_from_admin_knowledge_routes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $post = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Published',
        ]);

        $this->actingAs($alumni)->get(route('admin.knowledge.index'))->assertStatus(403);
        $this->actingAs($alumni)->get(route('admin.knowledge.edit', $post))->assertStatus(403);
    }

    /**
     * Test admin index lists all posts of all authors and all statuses.
     *
     * @return void
     */
    public function test_admin_index_displays_all_posts_and_statuses(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        KnowledgePost::create([
            'user_id' => $alumni1->id,
            'category' => 'Career',
            'title' => 'Alumni 1 Draft Post',
            'content' => 'Content.',
            'status' => 'Draft',
        ]);

        KnowledgePost::create([
            'user_id' => $alumni2->id,
            'category' => 'Interview',
            'title' => 'Alumni 2 Archived Post',
            'content' => 'Content.',
            'status' => 'Archived',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.knowledge.index'));
        $response->assertOk();
        $response->assertSee('Alumni 1 Draft Post');
        $response->assertSee('Alumni 2 Archived Post');
    }

    /**
     * Test admin can edit, update, and delete any post.
     *
     * @return void
     */
    public function test_admin_can_update_and_delete_any_post(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $post = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Original Title',
            'content' => 'Original Content.',
            'status' => 'Draft',
            'thumbnail' => UploadedFile::fake()->create('thumb.jpg', 50, 'image/jpeg')->store('knowledge-thumbnails', 'public'),
        ]);

        // 1. Admin can access edit page
        $this->actingAs($admin)->get(route('admin.knowledge.edit', $post))->assertOk();

        // 2. Admin can update (with thumbnail replacement)
        $newThumb = UploadedFile::fake()->create('new.png', 50, 'image/png');
        $oldPath = $post->thumbnail;

        $response = $this->actingAs($admin)->patch(route('knowledge.update', $post), [
            'category' => 'Success Story',
            'title' => 'Admin Updated Title',
            'content' => 'Original Content.',
            'status' => 'Published',
            'thumbnail' => $newThumb,
        ]);

        $response->assertRedirect(route('admin.knowledge.index'));
        $this->assertEquals('Admin Updated Title', $post->fresh()->title);
        $this->assertEquals('Success Story', $post->fresh()->category);
        $this->assertEquals('Published', $post->fresh()->status);
        $this->assertNotEquals($oldPath, $post->fresh()->thumbnail);

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($post->fresh()->thumbnail);

        // 3. Admin can delete post (deletes thumbnail file)
        $pathToDelete = $post->fresh()->thumbnail;
        $response = $this->actingAs($admin)->delete(route('knowledge.destroy', $post));
        $response->assertRedirect(route('admin.knowledge.index'));
        $this->assertDatabaseMissing('knowledge_posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($pathToDelete);
    }
}
