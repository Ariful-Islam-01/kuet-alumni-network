<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class JobCRUDTest
 *
 * Feature tests for the Job CRUD Management.
 * Verifies route permissions, validations, owner restrictions, and status criteria listing scopes.
 *
 * @package Tests\Feature
 */
class JobCRUDTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guest users are redirected to login for all job routes.
     *
     * @return void
     */
    public function test_guests_cannot_access_any_job_routes(): void
    {
        $this->get(route('jobs.index'))->assertRedirect(route('login'));
        $this->get(route('jobs.create'))->assertRedirect(route('login'));
        $this->post(route('jobs.store'), [])->assertRedirect(route('login'));
        $this->get(route('jobs.my-jobs'))->assertRedirect(route('login'));
    }

    /**
     * Test that students can only view jobs and are blocked from creating/modifying jobs.
     *
     * @return void
     */
    public function test_students_can_only_view_jobs(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description',
            'status' => 'Open',
        ]);

        // Student can access index & show
        $this->actingAs($student)->get(route('jobs.index'))->assertOk();
        $this->actingAs($student)->get(route('jobs.show', $job))->assertOk();

        // Student is denied access to my-jobs, create, store, edit, update, delete
        $this->actingAs($student)->get(route('jobs.my-jobs'))->assertStatus(403);
        $this->actingAs($student)->get(route('jobs.create'))->assertStatus(403);
        $this->actingAs($student)->post(route('jobs.store'), [])->assertStatus(403);
        $this->actingAs($student)->get(route('jobs.edit', $job))->assertStatus(403);
        $this->actingAs($student)->put(route('jobs.update', $job), [])->assertStatus(403);
        $this->actingAs($student)->delete(route('jobs.destroy', $job))->assertStatus(403);
    }

    /**
     * Test that alumni can perform full CRUD operations on their own job postings.
     *
     * @return void
     */
    public function test_alumni_can_manage_own_job_postings(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // 1. Can view creation form
        $this->actingAs($alumni)->get(route('jobs.create'))->assertOk();

        // 2. Can store new job posting
        $jobData = [
            'title' => 'Backend Developer',
            'company' => 'Google LLC',
            'location' => 'Silicon Valley',
            'employment_type' => 'Full-time',
            'job_type' => 'Hybrid',
            'description' => 'A standard backend description goes here.',
            'requirements' => 'Laravel experience.',
            'application_deadline' => now()->addDays(5)->toDateString(),
            'status' => 'Open',
        ];

        $response = $this->actingAs($alumni)->post(route('jobs.store'), $jobData);
        $response->assertRedirect(route('jobs.my-jobs'));

        $this->assertDatabaseHas('jobs', [
            'user_id' => $alumni->id,
            'title' => 'Backend Developer',
            'company' => 'Google LLC',
        ]);

        $job = Job::where('user_id', $alumni->id)->first();

        // 3. Can view own job edit form
        $this->actingAs($alumni)->get(route('jobs.edit', $job))->assertOk();

        // 4. Can update own job
        $updatedData = array_merge($jobData, ['title' => 'Senior Backend Developer']);
        $response = $this->actingAs($alumni)->put(route('jobs.update', $job), $updatedData);
        $response->assertRedirect(route('jobs.my-jobs'));

        $this->assertDatabaseHas('jobs', [
            'id' => $job->id,
            'title' => 'Senior Backend Developer',
        ]);

        // 5. Can delete own job
        $response = $this->actingAs($alumni)->delete(route('jobs.destroy', $job));
        $response->assertRedirect(route('jobs.my-jobs'));
        
        $this->assertDatabaseMissing('jobs', ['id' => $job->id]);
    }

    /**
     * Test that alumni cannot edit or delete another alumni's job postings.
     *
     * @return void
     */
    public function test_alumni_cannot_modify_other_alumni_jobs(): void
    {
        $alumni1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $job = Job::create([
            'user_id' => $alumni1->id,
            'title' => 'Software Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description',
            'status' => 'Open',
        ]);

        // alumni2 cannot edit, update, or delete alumni1's job
        $this->actingAs($alumni2)->get(route('jobs.edit', $job))->assertStatus(403);
        $this->actingAs($alumni2)->put(route('jobs.update', $job), [
            'title' => 'Hack Attempt',
            'company' => 'Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description',
            'status' => 'Open',
        ])->assertStatus(403);
        $this->actingAs($alumni2)->delete(route('jobs.destroy', $job))->assertStatus(403);
    }

    /**
     * Test that the public directory listing shows only jobs where status = Open.
     *
     * @return void
     */
    public function test_public_listing_shows_only_open_jobs(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // Open job
        Job::create([
            'user_id' => $alumni->id,
            'title' => 'Open Job Posting',
            'company' => 'Tech Corp',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'Description here.',
            'status' => 'Open',
        ]);

        // Closed job
        Job::create([
            'user_id' => $alumni->id,
            'title' => 'Closed Job Posting',
            'company' => 'Other Corp',
            'employment_type' => 'Full-time',
            'job_type' => 'On-site',
            'description' => 'Description here.',
            'status' => 'Closed',
        ]);

        $response = $this->actingAs($student)->get(route('jobs.index'));
        $response->assertOk();
        $response->assertSee('Open Job Posting');
        $response->assertDontSee('Closed Job Posting');
    }

    /**
     * Test validation rules for job creation.
     *
     * @return void
     */
    public function test_job_validation_rules(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // Submit empty form, must fail validation
        $response = $this->actingAs($alumni)->post(route('jobs.store'), []);
        $response->assertSessionHasErrors(['title', 'company', 'employment_type', 'job_type', 'description', 'status']);
    }
}
