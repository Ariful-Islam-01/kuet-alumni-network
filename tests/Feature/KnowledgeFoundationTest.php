<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KnowledgePost;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class KnowledgeFoundationTest
 *
 * Foundation tests for the Knowledge Hub module database schema and relationships.
 *
 * @package Tests\Feature
 */
class KnowledgeFoundationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test knowledge_posts table has exact columns specified by MSD.
     *
     * @return void
     */
    public function test_knowledge_posts_table_has_exact_columns_specified_by_msd(): void
    {
        $this->assertTrue(Schema::hasTable('knowledge_posts'));

        $expectedColumns = [
            'id',
            'user_id',
            'category',
            'title',
            'content',
            'thumbnail',
            'status',
            'created_at',
            'updated_at',
        ];

        // Assert all expected columns exist
        foreach ($expectedColumns as $column) {
            $this->assertTrue(
                Schema::hasColumn('knowledge_posts', $column),
                "Missing column: {$column}"
            );
        }

        // Assert NO forbidden columns exist
        $forbiddenColumns = [
            'slug',
            'tags',
            'comments',
            'likes',
            'views',
            'seo_title',
            'seo_description',
            'deleted_at', // softDeletes
            'reading_time',
            'featured',
        ];

        foreach ($forbiddenColumns as $column) {
            $this->assertFalse(
                Schema::hasColumn('knowledge_posts', $column),
                "Forbidden column found: {$column}"
            );
        }
    }

    /**
     * Test relationships on User and KnowledgePost models.
     *
     * @return void
     */
    public function test_knowledge_posts_relationships(): void
    {
        $user = User::factory()->create();

        $post = KnowledgePost::create([
            'user_id' => $user->id,
            'category' => 'Engineering',
            'title' => 'Sample Tech Article',
            'content' => 'Full article body content.',
            'thumbnail' => 'knowledge-thumbnails/sample.jpg',
            'status' => 'Published',
        ]);

        // 1. Assert user hasMany knowledgePosts relation
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->knowledgePosts());
        $this->assertTrue($user->knowledgePosts->contains($post));

        // 2. Assert knowledgePost belongsTo user relation
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $post->user());
        $this->assertEquals($user->id, $post->user->id);
    }
}
