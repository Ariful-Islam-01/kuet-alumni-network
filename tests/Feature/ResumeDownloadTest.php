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
 * Class ResumeDownloadTest
 *
 * Feature tests for the secure Resume Download bug fix.
 * Verifies role authorization check, non-owner restrictions, file presence check, and Laravel download response.
 *
 * @package Tests\Feature
 */
class ResumeDownloadTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guest users cannot download any resumes.
     *
     * @return void
     */
    public function test_guests_cannot_download_resumes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => User::factory()->create(['role' => User::ROLE_STUDENT])->id,
            'cover_letter' => 'Test cover letter',
            'resume_path' => 'resumes/test_resume.pdf',
            'status' => 'applied',
        ]);

        $this->get(route('applications.resume.download', $application))->assertRedirect(route('login'));
    }

    /**
     * Test that authorized users (owner alumni and applicant student) can download the resume,
     * and unauthorised users get a 403.
     *
     * @return void
     */
    public function test_resume_download_authorization_checks(): void
    {
        Storage::fake('public');

        $alumniOwner = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumniNonOwner = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $studentApplicant = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $studentNonApplicant = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $job = Job::create([
            'user_id' => $alumniOwner->id,
            'title' => 'Software Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);

        // Place a mock PDF file in fake public storage
        $file = UploadedFile::fake()->create('my_resume.pdf', 100, 'application/pdf');
        $resumePath = $file->store('resumes', 'public');

        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => $studentApplicant->id,
            'cover_letter' => 'Test cover letter',
            'resume_path' => $resumePath,
            'status' => 'applied',
        ]);

        // 1. Alumni Owner of the job can download the resume successfully
        $this->actingAs($alumniOwner)
            ->get(route('applications.resume.download', $application))
            ->assertOk();

        // 2. Student Applicant who submitted it can download the resume successfully
        $this->actingAs($studentApplicant)
            ->get(route('applications.resume.download', $application))
            ->assertOk();

        // 3. Alumni Non-Owner is blocked (403)
        $this->actingAs($alumniNonOwner)
            ->get(route('applications.resume.download', $application))
            ->assertStatus(403);

        // 4. Student Non-Applicant is blocked (403)
        $this->actingAs($studentNonApplicant)
            ->get(route('applications.resume.download', $application))
            ->assertStatus(403);
    }

    /**
     * Test that if the resume file does not exist on disk, the download route returns a Laravel 404 response.
     *
     * @return void
     */
    public function test_resume_download_fails_gracefully_when_file_is_missing(): void
    {
        Storage::fake('public');

        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer',
            'company' => 'A Company',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'A description.',
            'status' => 'Open',
        ]);

        // Relative path of a file that does not exist in fake storage
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => $student->id,
            'cover_letter' => 'Test cover letter',
            'resume_path' => 'resumes/non_existent_file.pdf',
            'status' => 'applied',
        ]);

        // Accessing the download route returns a proper Laravel 404 response
        $this->actingAs($alumni)
            ->get(route('applications.resume.download', $application))
            ->assertStatus(404);
    }
}
