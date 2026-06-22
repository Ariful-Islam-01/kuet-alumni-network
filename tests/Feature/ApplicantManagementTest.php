<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class ApplicantManagementTest
 *
 * Feature tests for the Applicant Management.
 * Verifies role permissions, status update boundaries, and owner constraints.
 *
 * @package Tests\Feature
 */
class ApplicantManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guests cannot access applicant management.
     *
     * @return void
     */
    public function test_guests_cannot_access_applicant_management(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => User::factory()->create(['role' => User::ROLE_STUDENT])->id,
            'cover_letter' => 'Letter',
            'resume_path' => 'resumes/fake.pdf',
            'status' => 'applied',
        ]);

        $this->get(route('jobs.applicants', $job))->assertRedirect(route('login'));
        $this->patch(route('applications.status.update', $application), [])->assertRedirect(route('login'));
    }

    /**
     * Test that alumni owners can view applicants and update statuses.
     *
     * @return void
     */
    public function test_alumni_owner_can_manage_applicants(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => $student->id,
            'cover_letter' => 'Letter',
            'resume_path' => 'resumes/fake.pdf',
            'status' => 'applied',
        ]);

        // 1. Owner can view applicants
        $response = $this->actingAs($alumni)->get(route('jobs.applicants', $job));
        $response->assertOk();
        $response->assertSee($student->name);

        // 2. Owner can update status to Shortlisted
        $response = $this->actingAs($alumni)->patch(route('applications.status.update', $application), [
            'status' => 'Shortlisted',
        ]);
        $response->assertRedirect();
        $this->assertEquals('Shortlisted', $application->fresh()->status);

        // 3. Owner cannot update status to invalid value
        $response = $this->actingAs($alumni)->patch(route('applications.status.update', $application), [
            'status' => 'Hired',
        ]);
        $response->assertSessionHasErrors(['status']);
        $this->assertEquals('Shortlisted', $application->fresh()->status);
    }

    /**
     * Test that alumni cannot view or update applicants for other alumni's job postings.
     *
     * @return void
     */
    public function test_alumni_denied_access_to_other_alumni_applicants(): void
    {
        $alumni1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        
        $job = Job::create([
            'user_id' => $alumni1->id,
            'title' => 'Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => User::factory()->create(['role' => User::ROLE_STUDENT])->id,
            'cover_letter' => 'Letter',
            'resume_path' => 'resumes/fake.pdf',
            'status' => 'applied',
        ]);

        // alumni2 cannot view applicants
        $this->actingAs($alumni2)->get(route('jobs.applicants', $job))->assertStatus(403);

        // alumni2 cannot update status
        $this->actingAs($alumni2)->patch(route('applications.status.update', $application), [
            'status' => 'Shortlisted',
        ])->assertStatus(403);
    }

    /**
     * Test that students and admins cannot access applicants or update status.
     *
     * @return void
     */
    public function test_students_and_admins_denied_access_to_applicant_management(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => $student->id,
            'cover_letter' => 'Letter',
            'resume_path' => 'resumes/fake.pdf',
            'status' => 'applied',
        ]);

        // Student denied
        $this->actingAs($student)->get(route('jobs.applicants', $job))->assertStatus(403);
        $this->actingAs($student)->patch(route('applications.status.update', $application), [
            'status' => 'Shortlisted',
        ])->assertStatus(403);

        // Admin denied
        $this->actingAs($admin)->get(route('jobs.applicants', $job))->assertStatus(403);
        $this->actingAs($admin)->patch(route('applications.status.update', $application), [
            'status' => 'Shortlisted',
        ])->assertStatus(403);
    }
}
