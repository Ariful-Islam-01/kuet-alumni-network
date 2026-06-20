<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class JobBoardTest
 *
 * Feature tests for the Job & Internship Board Foundation.
 * Verifies exact database schema column specifications and model relationship operations.
 *
 * @package Tests\Feature
 */
class JobBoardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the 'jobs' table has the exact columns specified in the MSD, with no additions or deletions.
     *
     * @return void
     */
    public function test_jobs_table_has_exact_columns_specified_by_msd(): void
    {
        $expectedColumns = [
            'id',
            'user_id',
            'title',
            'company',
            'location',
            'employment_type',
            'job_type',
            'description',
            'requirements',
            'application_deadline',
            'status',
            'created_at',
            'updated_at',
        ];

        $actualColumns = Schema::getColumnListing('jobs');

        // Sort both arrays to ensure order doesn't fail comparison
        sort($expectedColumns);
        sort($actualColumns);

        $this->assertEquals($expectedColumns, $actualColumns, 'The columns on the jobs table do not exactly match the specifications.');
    }

    /**
     * Test that the 'job_applications' table has the exact columns specified in the MSD, with no additions or deletions.
     *
     * @return void
     */
    public function test_job_applications_table_has_exact_columns_specified_by_msd(): void
    {
        $expectedColumns = [
            'id',
            'job_id',
            'student_id',
            'cover_letter',
            'resume_path',
            'status',
            'created_at',
            'updated_at',
        ];

        $actualColumns = Schema::getColumnListing('job_applications');

        sort($expectedColumns);
        sort($actualColumns);

        $this->assertEquals($expectedColumns, $actualColumns, 'The columns on the job_applications table do not exactly match the specifications.');
    }

    /**
     * Test model relationship associations (jobs, jobApplications).
     *
     * @return void
     */
    public function test_model_relationships(): void
    {
        // 1. Create a user (job poster)
        $poster = User::factory()->create([
            'role' => User::ROLE_ALUMNI,
            'is_verified' => true,
        ]);

        // 2. Create a job associated with the poster
        $job = Job::create([
            'user_id' => $poster->id,
            'title' => 'Software Engineering Intern',
            'company' => 'Google LLC',
            'location' => 'Silicon Valley',
            'employment_type' => 'Internship',
            'job_type' => 'On-site',
            'description' => 'Great opportunity for students.',
            'requirements' => 'Proficiency in PHP and SQL.',
            'application_deadline' => now()->addDays(30)->toDateString(),
            'status' => 'active',
        ]);

        // Assert Job -> belongsTo -> User relationship
        $this->assertNotNull($job->user);
        $this->assertEquals($poster->id, $job->user->id);

        // Assert User -> hasMany -> Job relationship
        $this->assertTrue($poster->jobs->contains($job));

        // 3. Create a user (student applicant)
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        // 4. Create a job application associated with the student and job
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => $student->id,
            'cover_letter' => 'I would love to join your team.',
            'resume_path' => 'resumes/resume.pdf',
            'status' => 'applied',
        ]);

        // Assert JobApplication -> belongsTo -> Job relationship
        $this->assertNotNull($application->job);
        $this->assertEquals($job->id, $application->job->id);

        // Assert JobApplication -> belongsTo -> User (student) relationship
        $this->assertNotNull($application->student);
        $this->assertEquals($student->id, $application->student->id);

        // Assert Job -> hasMany -> JobApplication relationship
        $this->assertTrue($job->applications->contains($application));

        // Assert User -> hasMany -> JobApplication relationship
        $this->assertTrue($student->jobApplications->contains($application));
    }
}
