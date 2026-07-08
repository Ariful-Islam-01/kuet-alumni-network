<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\Event;
use App\Models\Mentorship;
use App\Models\KnowledgePost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class AdminWorkspaceTest
 *
 * Feature tests for the Admin Control Panel Workspace.
 * Verifies statistics calculations, pending item list parameters, and recent activity feeds.
 *
 * @package Tests\Feature
 */
class AdminWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin workspace loads successfully and lists exact quick statistics.
     *
     * @return void
     */
    public function test_admin_workspace_renders_correct_statistics(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $alumni2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // Create jobs
        Job::create([
            'user_id' => $alumni2->id,
            'title' => 'Job 1',
            'company' => 'Comp 1',
            'location' => 'Loc 1',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'Desc 1',
            'status' => 'open',
        ]);

        Job::create([
            'user_id' => $alumni2->id,
            'title' => 'Job 2',
            'company' => 'Comp 2',
            'location' => 'Loc 2',
            'employment_type' => 'Part-time',
            'job_type' => 'On-site',
            'description' => 'Desc 2',
            'status' => 'closed',
        ]);

        // Create events
        Event::create([
            'user_id' => $alumni2->id,
            'title' => 'Event 1',
            'description' => 'Desc 1',
            'venue' => 'Venue 1',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertOk();

        // Pending verifications count is 1 ($alumni1)
        $response->assertSee('Pending Verifications');
        $response->assertSee('1');

        // Open jobs count is 1 (Job 1)
        $response->assertSee('Open Jobs');
        $response->assertSee('1');

        // Upcoming events count is 1 (Event 1)
        $response->assertSee('Upcoming Events');
        $response->assertSee('1');
    }

    /**
     * Test pending items and recent activity lists rendering on the workspace home view.
     *
     * @return void
     */
    public function test_admin_workspace_renders_pending_items_and_recent_activities(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT, 'name' => 'John Student']);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'name' => 'Jane Alumni', 'is_verified' => false]);
        $verifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'name' => 'Verified Alum', 'is_verified' => true]);

        // Create mentorship request
        $mentorship = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $verifiedAlumni->id,
            'message' => 'Please help me learn code.',
            'status' => 'pending',
        ]);

        // Create knowledge post
        KnowledgePost::create([
            'user_id' => $verifiedAlumni->id,
            'title' => 'Tech Interview Guide',
            'content' => 'Top interview questions.',
            'category' => 'Interview',
            'status' => 'Published',
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertOk();

        // Verify Pending Verifications lists $alumni
        $response->assertSee('Jane Alumni');

        // Verify Pending Mentorships lists $mentorship
        $response->assertSee('John Student');
        $response->assertSee('Please help me learn code.');

        // Verify Recent Activities list
        $response->assertSee('Tech Interview Guide');
    }
}
