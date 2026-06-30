<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KnowledgePost;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class KnowledgeCRUDTest
 *
 * Feature tests for Knowledge Post CRUD, thumbnail file uploads, and role security bounds.
 *
 * @package Tests\Feature
 */
class KnowledgeCRUDTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection bounds.
     *
     * @return void
     */
    public function test_guests_cannot_access_knowledge_routes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $post = KnowledgePost::create([
            'user_id' => $alumni->id,
            'category' => 'Career',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Published',
        ]);

        $this->get(route('knowledge.create'))->assertRedirect(route('login'));
        $this->post(route('knowledge.store'))->assertRedirect(route('login'));
        $this->get(route('knowledge.edit', $post))->assertRedirect(route('login'));
        $this->patch(route('knowledge.update', $post))->assertRedirect(route('login'));
        $this->delete(route('knowledge.destroy', $post))->assertRedirect(route('login'));
        $this->get(route('knowledge.my'))->assertRedirect(route('login'));
    }

    /**
     * Test role-based boundaries. Students cannot create, edit, update, or delete.
     *
     * @return void
     */
    public function test_student_cannot_manage_knowledge_posts(): void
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

        $this->actingAs($student)->get(route('knowledge.create'))->assertStatus(403);
        $this->actingAs($student)->post(route('knowledge.store'), [])->assertStatus(403);
        $this->actingAs($student)->get(route('knowledge.edit', $post))->assertStatus(403);
        $this->actingAs($student)->patch(route('knowledge.update', $post), [])->assertStatus(403);
        $this->actingAs($student)->delete(route('knowledge.destroy', $post))->assertStatus(403);
        $this->actingAs($student)->get(route('knowledge.my'))->assertStatus(403);
    }

    /**
     * Test verified alumni post operations.
     *
     * @return void
     */
    public function test_verified_alumni_can_manage_own_posts(): void
    {
        Storage::fake('public');

        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $otherAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Store
        $thumbnail = UploadedFile::fake()->create('thumbnail.jpg', 100, 'image/jpeg');
        $response = $this->actingAs($alumni)->post(route('knowledge.store'), [
            'category' => 'Career',
            'title' => 'KUET Career Roadmap',
            'content' => 'Full text content detailing tech roadmap.',
            'status' => 'Published',
            'thumbnail' => $thumbnail,
        ]);
        $response->assertRedirect(route('knowledge.my'));

        $post = KnowledgePost::where('title', 'KUET Career Roadmap')->first();
        $this->assertNotNull($post);
        $this->assertNotNull($post->thumbnail);
        Storage::disk('public')->assertExists($post->thumbnail);

        // 2. Can edit own post
        $this->actingAs($alumni)->get(route('knowledge.edit', $post))->assertOk();

        // 3. Update (with thumbnail replace)
        $newThumbnail = UploadedFile::fake()->create('new-thumb.png', 100, 'image/png');
        $oldPath = $post->thumbnail;

        $response = $this->actingAs($alumni)->patch(route('knowledge.update', $post), [
            'category' => 'Interview',
            'title' => 'Roadmap Updated',
            'content' => 'Full text content detailing tech roadmap.',
            'status' => 'Published',
            'thumbnail' => $newThumbnail,
        ]);
        $response->assertRedirect(route('knowledge.my'));
        $this->assertEquals('Roadmap Updated', $post->fresh()->title);
        $this->assertEquals('Interview', $post->fresh()->category);
        $this->assertNotEquals($oldPath, $post->fresh()->thumbnail);

        // Old file deleted, new file exists
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($post->fresh()->thumbnail);

        // 4. Cannot edit other alumni's post
        $this->actingAs($otherAlumni)->get(route('knowledge.edit', $post))->assertStatus(403);
        $this->actingAs($otherAlumni)->patch(route('knowledge.update', $post), ['title' => 'Hacked'])->assertStatus(403);
        $this->actingAs($otherAlumni)->delete(route('knowledge.destroy', $post))->assertStatus(403);

        // 5. Delete own post (deletes thumbnail file too)
        $pathToDelete = $post->fresh()->thumbnail;
        $response = $this->actingAs($alumni)->delete(route('knowledge.destroy', $post));
        $response->assertRedirect(route('knowledge.my'));
        $this->assertDatabaseMissing('knowledge_posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($pathToDelete);
    }

    /**
     * Test validation bounds.
     *
     * @return void
     */
    public function test_knowledge_post_validations(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Category must match in-list options
        $response = $this->actingAs($alumni)->post(route('knowledge.store'), [
            'category' => 'Invalid Category',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Published',
        ]);
        $response->assertSessionHasErrors(['category']);

        // 2. Status must match in-list options
        $response = $this->actingAs($alumni)->post(route('knowledge.store'), [
            'category' => 'Career',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Invalid Status',
        ]);
        $response->assertSessionHasErrors(['status']);

        // 3. Thumbnail size validation (e.g. oversized)
        $largeThumb = UploadedFile::fake()->create('large.jpg', 2500, 'image/jpeg');
        $response = $this->actingAs($alumni)->post(route('knowledge.store'), [
            'category' => 'Career',
            'title' => 'Title',
            'content' => 'Content',
            'status' => 'Published',
            'thumbnail' => $largeThumb,
        ]);
        $response->assertSessionHasErrors(['thumbnail']);
    }

    /**
     * Test My Knowledge lists only own posts, newest first.
     *
     * @return void
     */
    public function test_my_knowledge_lists_only_own_posts_newest_first(): void
    {
        $alumni1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $post1 = KnowledgePost::create([
            'user_id' => $alumni1->id,
            'category' => 'Career',
            'title' => 'Article 1 by Alumni 1',
            'content' => 'Body',
            'status' => 'Published',
        ]);
        $post1->created_at = now()->subDays(2);
        $post1->save();

        $post2 = KnowledgePost::create([
            'user_id' => $alumni1->id,
            'category' => 'Interview',
            'title' => 'Article 2 by Alumni 1',
            'content' => 'Body',
            'status' => 'Published',
        ]);
        $post2->created_at = now();
        $post2->save();

        $otherPost = KnowledgePost::create([
            'user_id' => $alumni2->id,
            'category' => 'Career',
            'title' => 'Article by Alumni 2',
            'content' => 'Body',
            'status' => 'Published',
        ]);

        $response = $this->actingAs($alumni1)->get(route('knowledge.my'));
        $response->assertOk();
        $response->assertSee('Article 1 by Alumni 1');
        $response->assertSee('Article 2 by Alumni 1');
        $response->assertDontSee('Article by Alumni 2');
        $response->assertSeeInOrder(['Article 2 by Alumni 1', 'Article 1 by Alumni 1']);
    }
}
