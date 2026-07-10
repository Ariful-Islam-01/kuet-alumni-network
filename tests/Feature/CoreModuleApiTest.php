<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\Event;
use App\Models\KnowledgePost;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Class CoreModuleApiTest
 *
 * Feature tests for core module read-only REST APIs.
 *
 * @package Tests\Feature
 */
class CoreModuleApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test protected endpoints reject unauthenticated requests.
     *
     * @return void
     */
    public function test_protected_endpoints_require_authentication(): void
    {
        $this->getJson('/api/profile')->assertStatus(401);
        $this->getJson('/api/alumni')->assertStatus(401);
        $this->getJson('/api/alumni/1')->assertStatus(401);
        $this->getJson('/api/jobs')->assertStatus(401);
        $this->getJson('/api/jobs/1')->assertStatus(401);
        $this->getJson('/api/events')->assertStatus(401);
        $this->getJson('/api/events/1')->assertStatus(401);
        $this->getJson('/api/knowledge')->assertStatus(401);
        $this->getJson('/api/knowledge/1')->assertStatus(401);
        $this->getJson('/api/notifications')->assertStatus(401);
    }

    /**
     * Test authenticated profile API endpoint.
     *
     * @return void
     */
    public function test_authenticated_user_can_fetch_profile_api(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/profile');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'User profile retrieved successfully.',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => [
                        'id',
                        'name',
                        'email',
                        'role',
                        'profile',
                    ],
                ],
            ]);
    }

    /**
     * Test alumni directory listing and detail APIs.
     *
     * @return void
     */
    public function test_alumni_directory_api_endpoints(): void
    {
        $user = User::factory()->create();
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/alumni');
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Alumni directory retrieved successfully.',
            ]);

        $detailResponse = $this->getJson('/api/alumni/' . $alumni->id);
        $detailResponse->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $alumni->id,
                    'role' => User::ROLE_ALUMNI,
                ],
            ]);
    }

    /**
     * Test jobs listing and detail APIs.
     *
     * @return void
     */
    public function test_jobs_api_endpoints(): void
    {
        $user = User::factory()->create();
        $job = Job::create([
            'user_id' => $user->id,
            'title' => 'Software Engineer',
            'company' => 'Tech Corp',
            'location' => 'Dhaka',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'Great position.',
            'status' => 'open',
        ]);

        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/jobs')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Job postings retrieved successfully.',
            ]);

        $this->getJson('/api/jobs/' . $job->id)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $job->id,
                    'title' => 'Software Engineer',
                ],
            ]);
    }

    /**
     * Test events listing and detail APIs.
     *
     * @return void
     */
    public function test_events_api_endpoints(): void
    {
        $user = User::factory()->create();
        $event = Event::create([
            'user_id' => $user->id,
            'title' => 'Alumni Reunion 2026',
            'description' => 'Annual grand gathering.',
            'venue' => 'KUET Campus',
            'event_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 100,
            'status' => 'Upcoming',
        ]);

        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/events')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->getJson('/api/events/' . $event->id)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $event->id,
                    'title' => 'Alumni Reunion 2026',
                ],
            ]);
    }

    /**
     * Test knowledge hub listing and detail APIs.
     *
     * @return void
     */
    public function test_knowledge_post_api_endpoints(): void
    {
        $user = User::factory()->create();
        $post = KnowledgePost::create([
            'user_id' => $user->id,
            'title' => 'Laravel Best Practices',
            'content' => 'Comprehensive guide.',
            'category' => 'Technology',
            'status' => 'Published',
        ]);

        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/knowledge')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->getJson('/api/knowledge/' . $post->id)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $post->id,
                    'title' => 'Laravel Best Practices',
                ],
            ]);
    }

    /**
     * Test public community discussions listing and detail APIs.
     *
     * @return void
     */
    public function test_public_discussions_api_endpoints(): void
    {
        $user = User::factory()->create();
        $discussion = Discussion::create([
            'user_id' => $user->id,
            'title' => 'Career Guidance Discussion',
            'content' => 'How to prepare for higher studies?',
            'category' => 'Career',
            'status' => 'Open',
        ]);

        DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => $user->id,
            'content' => 'Check university websites.',
        ]);

        // Unauthenticated access allowed for public discussions API
        $this->getJson('/api/discussions')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->getJson('/api/discussions/' . $discussion->id)
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $discussion->id,
                    'title' => 'Career Guidance Discussion',
                ],
            ]);
    }

    /**
     * Test notifications API endpoint.
     *
     * @return void
     */
    public function test_notifications_api_endpoint(): void
    {
        $user = User::factory()->create();
        Notification::send($user->id, 'Test Notice', 'System update notification.', 'info');

        Sanctum::actingAs($user, ['*']);

        $this->getJson('/api/notifications')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Notifications retrieved successfully.',
            ])
            ->assertJsonCount(1, 'data');
    }
}
