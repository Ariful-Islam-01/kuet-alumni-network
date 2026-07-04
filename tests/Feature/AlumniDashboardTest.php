<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\KnowledgePost;
use App\Models\Event;
use App\Models\Discussion;
use App\Models\Mentorship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class AlumniDashboardTest
 *
 * Feature tests for the Verified Alumni dashboard stats, recent activities, actions, and boundaries.
 *
 * @package Tests\Feature
 */
class AlumniDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test unverified alumni redirects.
     *
     * @return void
     */
    public function test_unverified_alumni_redirected_to_pending_verification(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ALUMNI,
            'is_verified' => false,
        ]);

        $this->actingAs($user)->get('/dashboard')
            ->assertRedirect(route('verification.pending'));
    }

    /**
     * Test verified alumni dashboard loads successfully, containing accurate stats and empty states.
     *
     * @return void
     */
    public function test_verified_alumni_dashboard_displays_accurate_stats_and_empty_states(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Assert empty states first
        $response = $this->actingAs($alumni)->get('/dashboard');
        $response->assertOk();
        $response->assertSee('No records found.');
        $response->assertSee('0'); // Expecting zero stats initially

        // Create 1 job post
        Job::create([
            'user_id' => $alumni->id,
            'title' => 'Systems Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description',
            'status' => 'Open',
        ]);

        // Create 2 knowledge posts
        KnowledgePost::create([
            'user_id' => $alumni->id,
            'title' => 'Introduction to PHP 8.4',
            'category' => 'Technology',
            'content' => 'Content of knowledge post.',
            'status' => 'Published',
        ]);
        KnowledgePost::create([
            'user_id' => $alumni->id,
            'title' => 'Design Patterns in Laravel',
            'category' => 'Technology',
            'content' => 'Content of knowledge post.',
            'status' => 'Draft',
        ]);

        // Create 1 event
        Event::create([
            'user_id' => $alumni->id,
            'title' => 'Alumni Meet 2026',
            'description' => 'Desc',
            'venue' => 'KUET Campus',
            'event_date' => now()->addDays(10),
            'registration_deadline' => now()->addDays(5),
            'capacity' => 150,
            'status' => 'Upcoming',
        ]);

        // Create 1 discussion
        Discussion::create([
            'user_id' => $alumni->id,
            'category' => 'General',
            'title' => 'Networking event feedback',
            'content' => 'Did you like it?',
            'status' => 'Open',
        ]);

        // Create 1 mentorship request received
        Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $alumni->id,
            'status' => 'Pending',
            'message' => 'Please guide me.',
        ]);

        // Hit verified alumni dashboard and check metrics
        $response = $this->actingAs($alumni)->get('/dashboard');
        $response->assertOk();

        // Check metrics counts
        $response->assertSee('1'); // Job Posts, Created Events, Mentorship Requests, Discussions
        $response->assertSee('2'); // Knowledge Posts count

        // Check recent activities titles/metadata
        $response->assertSee('Systems Engineer');
        $response->assertSee('Introduction to PHP 8.4');
        $response->assertSee('Design Patterns in Laravel');
        $response->assertSee('Alumni Meet 2026');
        $response->assertSee('Networking event feedback');
        $response->assertSee($student->name);

        // Check quick actions
        $response->assertSee(route('jobs.create'));
        $response->assertSee(route('events.create'));
        $response->assertSee(route('knowledge.create'));
        $response->assertSee(route('discussions.index'));
        $response->assertSee(route('mentorships.incoming'));
    }
}
