<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DiscussionFoundationTest
 *
 * Validates the database schemas and relationships for Community Discussion models.
 *
 * @package Tests\Feature
 */
class DiscussionFoundationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test discussions schema matches parameters lock exactly.
     *
     * @return void
     */
    public function test_discussions_table_has_exact_columns_specified_by_msd(): void
    {
        $tableName = 'discussions';

        $this->assertTrue(Schema::hasTable($tableName));

        $expectedColumns = [
            'id',
            'user_id',
            'category',
            'title',
            'content',
            'status',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $col) {
            $this->assertTrue(Schema::hasColumn($tableName, $col), "Missing column: {$col}");
        }

        // Verify no illegal columns were added
        $illegalColumns = [
            'slug',
            'attachments',
            'images',
            'likes',
            'votes',
            'reports',
            'pinned',
            'views',
            'soft_deletes',
            'deleted_at',
        ];

        foreach ($illegalColumns as $col) {
            $this->assertFalse(Schema::hasColumn($tableName, $col), "Illegal column present: {$col}");
        }
    }

    /**
     * Test discussion replies schema matches parameters lock exactly.
     *
     * @return void
     */
    public function test_discussion_replies_table_has_exact_columns_specified_by_msd(): void
    {
        $tableName = 'discussion_replies';

        $this->assertTrue(Schema::hasTable($tableName));

        $expectedColumns = [
            'id',
            'discussion_id',
            'user_id',
            'content',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $col) {
            $this->assertTrue(Schema::hasColumn($tableName, $col), "Missing column: {$col}");
        }

        // Verify no illegal columns were added
        $illegalColumns = [
            'slug',
            'likes',
            'votes',
            'parent_reply_id',
            'nested',
        ];

        foreach ($illegalColumns as $col) {
            $this->assertFalse(Schema::hasColumn($tableName, $col), "Illegal column present: {$col}");
        }
    }

    /**
     * Test models relationship setup.
     *
     * @return void
     */
    public function test_discussion_model_relationships(): void
    {
        $user = User::factory()->create();

        $discussion = Discussion::create([
            'user_id' => $user->id,
            'category' => 'Programming',
            'title' => 'Laravel 12 Discussion',
            'content' => 'What is new in Laravel 12?',
            'status' => 'Open',
        ]);

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $user->id,
            'content' => 'It uses PHP 8.2+ by default.',
        ]);

        // Assert relationships on User
        $this->assertTrue($user->discussions->contains($discussion));
        $this->assertTrue($user->discussionReplies->contains($reply));

        // Assert relationships on Discussion
        $this->assertEquals($user->id, $discussion->user->id);
        $this->assertTrue($discussion->replies->contains($reply));

        // Assert relationships on DiscussionReply
        $this->assertEquals($user->id, $reply->user->id);
        $this->assertEquals($discussion->id, $reply->discussion->id);
    }
}
