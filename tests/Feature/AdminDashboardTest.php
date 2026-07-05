<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\Event;
use App\Models\Discussion;
use App\Models\KnowledgePost;
use App\Models\Mentorship;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class AdminDashboardTest
 *
 * Feature tests for the Admin dashboard metrics, Chart.js datasets, recent activities, actions, and boundaries.
 *
 * @package Tests\Feature
 */
class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test student and alumni role group block rules for Admin dashboard page views.
     *
     * @return void
     */
    public function test_non_admins_load_their_own_dashboards_on_dashboard_route(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $response = $this->actingAs($student)->get('/dashboard');
        $response->assertOk();
        $response->assertViewIs('dashboard.student');

        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $response = $this->actingAs($alumni)->get('/dashboard');
        $response->assertOk();
        $response->assertViewIs('dashboard.alumni');
    }

    /**
     * Test admin dashboard loads successfully with KPIs, chart data structure, and activities.
     *
     * @return void
     */
    public function test_admin_dashboard_displays_accurate_kpis_and_chart_datasets(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // Create profile details for verified alumni to check department/batch charts
        Profile::create([
            'user_id' => $alumni->id,
            'department' => 'CSE',
            'batch' => '16',
            'graduation_year' => 2020,
        ]);

        // Create other resources to verify KPIs
        Job::create([
            'user_id' => $alumni->id,
            'title' => 'QA Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description',
            'status' => 'Open',
        ]);

        Event::create([
            'user_id' => $alumni->id,
            'title' => 'Web Dev Workshop',
            'description' => 'A workshop desc.',
            'venue' => 'Virtual',
            'event_date' => now()->addDays(3),
            'registration_deadline' => now()->addDays(1),
            'capacity' => 50,
            'status' => 'Upcoming',
        ]);

        Discussion::create([
            'user_id' => $student->id,
            'category' => 'Programming',
            'title' => 'Laravel 12 route routing',
            'content' => 'Content...',
            'status' => 'Open',
        ]);

        KnowledgePost::create([
            'user_id' => $alumni->id,
            'title' => 'PHP 8.4 property hooks',
            'category' => 'Technology',
            'content' => 'Hooks details...',
            'status' => 'Published',
        ]);

        Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $alumni->id,
            'status' => 'Pending',
            'message' => 'Advice.',
        ]);

        // Access dashboard
        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertOk();
        $response->assertViewIs('dashboard.admin');

        // Verify KPIs are computed and returned
        $response->assertViewHas('kpis');
        $kpis = $response->viewData('kpis');
        $this->assertEquals(3, $kpis['total_users_count']); // Admin, Student, Alumni
        $this->assertEquals(1, $kpis['students_count']);
        $this->assertEquals(1, $kpis['verified_alumni_count']);
        $this->assertEquals(1, $kpis['jobs_count']);
        $this->assertEquals(1, $kpis['events_count']);
        $this->assertEquals(1, $kpis['knowledge_posts_count']);
        $this->assertEquals(1, $kpis['discussions_count']);
        $this->assertEquals(1, $kpis['mentorship_requests_count']);

        // Verify Chart datasets are computed
        $response->assertViewHas('alumniByDeptChart');
        $response->assertViewHas('alumniByBatchChart');
        $response->assertViewHas('jobsByStatusChart');
        $response->assertViewHas('eventsOverviewChart');
        $response->assertViewHas('knowledgeByCatChart');
        $response->assertViewHas('mentorshipByStatusChart');

        // Check department chart data
        $deptChart = $response->viewData('alumniByDeptChart');
        $this->assertContains('CSE', $deptChart['labels']);
        $this->assertContains(1, $deptChart['counts']);

        // Check batch chart data
        $batchChart = $response->viewData('alumniByBatchChart');
        $this->assertContains('16', $batchChart['labels']);
        $this->assertContains(1, $batchChart['counts']);

        // Verify Recent Activities exist
        $response->assertSee('QA Engineer');
        $response->assertSee('Web Dev Workshop');
        $response->assertSee('Laravel 12 route routing');
        $response->assertSee('PHP 8.4 property hooks');

        // Verify Quick Actions routes are present
        $response->assertSee(route('admin.verifications.index'));
        $response->assertSee(route('jobs.index'));
        $response->assertSee(route('events.index'));
        $response->assertSee(route('admin.knowledge.index'));
        $response->assertSee(route('admin.discussions.index'));
        $response->assertSee(route('alumni.index'));
    }
}
