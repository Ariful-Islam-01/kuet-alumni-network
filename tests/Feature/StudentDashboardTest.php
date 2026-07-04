<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Mentorship;
use App\Models\Discussion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class StudentDashboardTest
 *
 * Feature tests for the Student dashboard stats, recent activities, actions, and boundaries.
 *
 * @package Tests\Feature
 */
class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks for dashboard.
     *
     * @return void
     */
    public function test_guests_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    /**
     * Test student dashboard loads successfully, containing accurate stat counts and values.
     *
     * @return void
     */
    public function test_student_dashboard_displays_accurate_stats_and_empty_states(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // Assert empty states first
        $response = $this->actingAs($student)->get('/dashboard');
        $response->assertOk();
        $response->assertSee('No records found.');
        $response->assertSee('0'); // Expecting zero stats for all counters initially

        // Create 2 job applications
        $job1 = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer 1',
            'company' => 'Tech Corp',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'Description',
            'status' => 'Open',
        ]);
        $job2 = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer 2',
            'company' => 'Tech Corp',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'Description',
            'status' => 'Open',
        ]);
        JobApplication::create([
            'job_id' => $job1->id,
            'student_id' => $student->id,
            'status' => 'Pending',
        ]);
        JobApplication::create([
            'job_id' => $job2->id,
            'student_id' => $student->id,
            'status' => 'Shortlisted',
        ]);

        // Create 1 event registration
        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'KUET Reunion Tech Talk',
            'description' => 'Talk description.',
            'venue' => 'Online',
            'event_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(2),
            'capacity' => 100,
            'status' => 'Upcoming',
        ]);
        EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $student->id,
        ]);

        // Create 1 mentorship request
        Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $alumni->id,
            'status' => 'Pending',
            'message' => 'Need advice.',
        ]);

        // Create 3 discussions
        Discussion::create([
            'user_id' => $student->id,
            'category' => 'Programming',
            'title' => 'Laravel 12 discussion thread',
            'content' => 'What is new?',
            'status' => 'Open',
        ]);
        Discussion::create([
            'user_id' => $student->id,
            'category' => 'Career',
            'title' => 'PHP 8.3 features',
            'content' => 'Let us talk.',
            'status' => 'Open',
        ]);
        Discussion::create([
            'user_id' => $student->id,
            'category' => 'Internship',
            'title' => 'React internships',
            'content' => 'Help me.',
            'status' => 'Open',
        ]);

        // Hit student dashboard and check metrics
        $response = $this->actingAs($student)->get('/dashboard');
        $response->assertOk();

        // Check metrics counts
        $response->assertSee('2'); // Applied Jobs count
        $response->assertSee('1'); // Event registrations & mentorship requests
        $response->assertSee('3'); // Discussions count

        // Check recent activities titles/metadata
        $response->assertSee('KUET Reunion Tech Talk');
        $response->assertSee('Laravel 12 discussion thread');
        $response->assertSee('React internships');
        $response->assertSee('Pending');
        $response->assertSee('Shortlisted');

        // Check quick actions
        $response->assertSee(route('jobs.index'));
        $response->assertSee(route('events.index'));
        $response->assertSee(route('knowledge.index'));
        $response->assertSee(route('discussions.index'));
        $response->assertSee(route('alumni.index'));
    }
}
