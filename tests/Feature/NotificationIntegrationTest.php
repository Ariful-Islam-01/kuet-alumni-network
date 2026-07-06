<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Job;
use App\Models\Event;
use App\Models\Discussion;
use App\Models\Mentorship;
use App\Models\Notification;
use App\Models\JobApplication;
use App\Models\DiscussionReply;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Class NotificationIntegrationTest
 *
 * Feature tests for notification triggers integrated into other modules.
 *
 * @package Tests\Feature
 */
class NotificationIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Set up testing environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /**
     * Test notification generated on alumni approval.
     */
    public function test_notification_on_alumni_verification_approved(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);

        $response = $this->actingAs($admin)->post(route('admin.verifications.approve', $alumni));
        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $alumni->id,
            'title' => 'Account Approved',
            'type' => 'success',
            'reference_type' => User::class,
            'reference_id' => $alumni->id,
        ]);
    }

    /**
     * Test notification generated on job application submission (for both student and alumni owner).
     */
    public function test_notification_on_job_application_submitted(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $job = Job::create([
            'user_id' => $alumni->id,
            'title' => 'Software Engineer',
            'company' => 'Google',
            'location' => 'Silicon Valley',
            'employment_type' => 'Full-time',
            'job_type' => 'Remote',
            'description' => 'Job description goes here.',
            'status' => 'open',
        ]);

        $file = UploadedFile::fake()->create('resume.pdf', 500, 'application/pdf');

        $response = $this->actingAs($student)->post(route('jobs.apply.store', $job), [
            'cover_letter' => 'I would love to apply for this job.',
            'resume' => $file,
        ]);

        $response->assertRedirect(route('applications.my'));

        // Notification 1: Applicant
        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'title' => 'Application Submitted',
            'type' => 'info',
            'reference_type' => JobApplication::class,
        ]);

        // Notification 2: Job Owner
        $this->assertDatabaseHas('notifications', [
            'user_id' => $alumni->id,
            'title' => 'New Job Application',
            'type' => 'info',
            'reference_type' => JobApplication::class,
        ]);
    }

    /**
     * Test notification generated on mentorship request.
     */
    public function test_notification_on_mentorship_requested(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $mentor = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $response = $this->actingAs($student)->post(route('mentorships.store', $mentor), [
            'message' => 'Please mentor me.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $mentor->id,
            'title' => 'New Mentorship Request',
            'type' => 'info',
            'reference_type' => Mentorship::class,
        ]);
    }

    /**
     * Test notifications generated on mentorship request acceptance/rejection.
     */
    public function test_notification_on_mentorship_status_updates(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $mentor = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $mentorship = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor->id,
            'message' => 'Message text',
            'status' => 'pending',
        ]);

        // Accept
        $response = $this->actingAs($mentor)->patch(route('mentorships.status.update', $mentorship), [
            'status' => 'Accepted',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'title' => 'Mentorship Request Accepted',
            'type' => 'success',
            'reference_type' => Mentorship::class,
            'reference_id' => $mentorship->id,
        ]);

        // Reject
        $response = $this->actingAs($mentor)->patch(route('mentorships.status.update', $mentorship), [
            'status' => 'Rejected',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'title' => 'Mentorship Request Rejected',
            'type' => 'danger',
            'reference_type' => Mentorship::class,
            'reference_id' => $mentorship->id,
        ]);
    }

    /**
     * Test notification generated on event registration.
     */
    public function test_notification_on_event_registration(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $event = Event::create([
            'user_id' => $alumni->id,
            'title' => 'Alumni Get Together',
            'description' => 'Description',
            'venue' => 'Main Campus',
            'event_date' => now()->addDays(2),
            'registration_deadline' => now()->addDay(),
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $response = $this->actingAs($student)->post(route('events.register', $event));
        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $student->id,
            'title' => 'Event Registration Successful',
            'type' => 'success',
        ]);
    }

    /**
     * Test notification generated on discussion reply (if not owner).
     */
    public function test_notification_on_discussion_reply_added(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $discussion = Discussion::create([
            'user_id' => $alumni->id,
            'title' => 'Higher Studies in USA',
            'content' => 'USA admission guidelines.',
            'category' => 'Higher Studies',
            'status' => 'Open',
        ]);

        // Reply by another user -> triggers notification
        $response = $this->actingAs($student)->post(route('replies.store', $discussion), [
            'content' => 'I agree with the points.',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $alumni->id,
            'title' => 'New Discussion Reply',
            'type' => 'info',
            'reference_type' => DiscussionReply::class,
        ]);

        // Reply by thread owner -> does not trigger notification to self
        Notification::truncate();
        $response2 = $this->actingAs($alumni)->post(route('replies.store', $discussion), [
            'content' => 'I am the owner replying to my own topic.',
        ]);
        $response2->assertRedirect();

        $this->assertDatabaseMissing('notifications', [
            'user_id' => $alumni->id,
        ]);
    }
}
