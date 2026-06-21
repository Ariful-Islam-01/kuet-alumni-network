<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class JobApplicationTest
 *
 * Feature tests for the Job Application Workflow.
 * Verifies role permissions, duplicate prevention, resume validation, and relative path storage.
 *
 * @package Tests\Feature
 */
class JobApplicationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guests cannot access application routes.
     *
     * @return void
     */
    public function test_guests_cannot_access_application_routes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Intern',
            'company' => 'A Company',
            'employment_type' => 'Internship',
            'job_type' => 'Remote',
            'description' => 'A job description.',
            'status' => 'Open',
        ]);

        $this->get(route('jobs.apply', $job))->assertRedirect(route('login'));
        $this->post(route('jobs.apply.store', $job), [])->assertRedirect(route('login'));
        $this->get(route('applications.my'))->assertRedirect(route('login'));
    }

    /**
     * Test that only students can apply for jobs and access my-applications.
     * Alumni and Admins are denied.
     *
     * @return void
     */
    public function test_only_students_can_apply(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Intern',
            'company' => 'A Company',
            'employment_type' => 'Internship',
            'job_type' => 'Remote',
            'description' => 'A job description.',
            'status' => 'Open',
        ]);

        // Student can view form and access my applications
        $this->actingAs($student)->get(route('jobs.apply', $job))->assertOk();
        $this->actingAs($student)->get(route('applications.my'))->assertOk();

        // Alumni is denied
        $this->actingAs($alumni)->get(route('jobs.apply', $job))->assertStatus(403);
        $this->actingAs($alumni)->post(route('jobs.apply.store', $job), [])->assertStatus(403);
        $this->actingAs($alumni)->get(route('applications.my'))->assertStatus(403);

        // Admin is denied
        $this->actingAs($admin)->get(route('jobs.apply', $job))->assertStatus(403);
        $this->actingAs($admin)->post(route('jobs.apply.store', $job), [])->assertStatus(403);
        $this->actingAs($admin)->get(route('applications.my'))->assertStatus(403);
    }

    /**
     * Test that resume files must be PDFs and maximum 2 MB.
     *
     * @return void
     */
    public function test_resume_validation_rules(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Intern',
            'company' => 'A Company',
            'employment_type' => 'Internship',
            'job_type' => 'Remote',
            'description' => 'A job description.',
            'status' => 'Open',
        ]);

        // 1. Submit invalid file type (e.g., png)
        $invalidType = [
            'cover_letter' => 'My cover letter text.',
            'resume' => UploadedFile::fake()->create('resume.png', 500, 'image/png'),
        ];
        $response = $this->actingAs($student)->post(route('jobs.apply.store', $job), $invalidType);
        $response->assertSessionHasErrors(['resume']);

        // 2. Submit oversized file (e.g., > 2048 KB)
        $oversizedFile = [
            'cover_letter' => 'My cover letter text.',
            'resume' => UploadedFile::fake()->create('resume.pdf', 3000, 'application/pdf'),
        ];
        $response = $this->actingAs($student)->post(route('jobs.apply.store', $job), $oversizedFile);
        $response->assertSessionHasErrors(['resume']);
    }

    /**
     * Test successful application submission, relative path storage, and duplicate prevention.
     *
     * @return void
     */
    public function test_successful_application_and_duplicate_prevention(): void
    {
        Storage::fake('public');

        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Intern',
            'company' => 'A Company',
            'employment_type' => 'Internship',
            'job_type' => 'Remote',
            'description' => 'A job description.',
            'status' => 'Open',
        ]);

        $validData = [
            'cover_letter' => 'My cover letter text.',
            'resume' => UploadedFile::fake()->create('my_resume.pdf', 1000, 'application/pdf'),
        ];

        // Submit application
        $response = $this->actingAs($student)->post(route('jobs.apply.store', $job), $validData);
        $response->assertRedirect(route('applications.my'));

        // Assert file exists in fake storage 'public/resumes'
        $application = JobApplication::where('student_id', $student->id)->where('job_id', $job->id)->first();
        $this->assertNotNull($application);
        $this->assertNotNull($application->resume_path);
        
        // Stored path must be relative (e.g. resumes/filename.pdf) and not absolute
        $this->assertStringStartsNotWith('http', $application->resume_path);
        $this->assertStringStartsNotWith('/storage', $application->resume_path);
        Storage::disk('public')->assertExists($application->resume_path);

        // Attempting to submit a second application should fail duplicate check
        $response = $this->actingAs($student)->post(route('jobs.apply.store', $job), $validData);
        $response->assertRedirect(route('jobs.show', $job));
        $response->assertSessionHasErrors(['error']);
    }
}
