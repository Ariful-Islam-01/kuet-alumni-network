<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mentorship;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class MentorshipRequestTest
 *
 * Feature tests for the Mentorship Request System.
 * Verifies role permissions, target validations, duplicate request blocking, and resubmission after rejection.
 *
 * @package Tests\Feature
 */
class MentorshipRequestTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guests are redirected to login.
     *
     * @return void
     */
    public function test_guests_cannot_access_request_routes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $this->get(route('mentorships.create', $alumni))->assertRedirect(route('login'));
        $this->post(route('mentorships.store', $alumni), [])->assertRedirect(route('login'));
    }

    /**
     * Test role-based access: only students can request mentorship.
     *
     * @return void
     */
    public function test_only_students_can_request_mentorship(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumniMentor = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumniNonMentor = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Eager create profiles to prevent missing variables in view
        Profile::create(['user_id' => $alumniMentor->id]);

        // Student can access
        $this->actingAs($student)->get(route('mentorships.create', $alumniMentor))->assertOk();

        // Alumni cannot access (GET or POST)
        $this->actingAs($alumniNonMentor)->get(route('mentorships.create', $alumniMentor))->assertStatus(403);
        $this->actingAs($alumniNonMentor)->post(route('mentorships.store', $alumniMentor), ['message' => 'hi'])->assertStatus(403);

        // Admin cannot access
        $this->actingAs($admin)->get(route('mentorships.create', $alumniMentor))->assertStatus(403);
        $this->actingAs($admin)->post(route('mentorships.store', $alumniMentor), ['message' => 'hi'])->assertStatus(403);
    }

    /**
     * Test that mentorship requests can only target verified alumni.
     * Unverified alumni return 404.
     *
     * @return void
     */
    public function test_mentorship_requests_must_target_verified_alumni(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        
        $unverifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $studentTarget = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Target is unverified alumni
        $this->actingAs($student)->get(route('mentorships.create', $unverifiedAlumni))->assertStatus(404);
        $this->actingAs($student)->post(route('mentorships.store', $unverifiedAlumni), ['message' => 'hi'])->assertStatus(404);

        // Target is not even alumni (e.g. another student)
        $this->actingAs($student)->get(route('mentorships.create', $studentTarget))->assertStatus(404);
        $this->actingAs($student)->post(route('mentorships.store', $studentTarget), ['message' => 'hi'])->assertStatus(404);
    }

    /**
     * Test that duplicate active requests (pending or accepted) are blocked,
     * but if a request was rejected, resubmission is allowed.
     *
     * @return void
     */
    public function test_duplicate_active_requests_and_resubmission_on_rejection(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        Profile::create(['user_id' => $alumni->id]);

        // 1. Submit a first mentorship request
        $response = $this->actingAs($student)->post(route('mentorships.store', $alumni), [
            'message' => 'First message introduction details.'
        ]);
        $response->assertRedirect(route('alumni.show', $alumni));
        
        $this->assertDatabaseHas('mentorships', [
            'student_id' => $student->id,
            'mentor_id' => $alumni->id,
            'status' => 'pending',
        ]);

        $request1 = Mentorship::where('student_id', $student->id)->where('mentor_id', $alumni->id)->first();

        // 2. Attempting a duplicate while status is 'pending' gets rejected
        $response = $this->actingAs($student)->post(route('mentorships.store', $alumni), [
            'message' => 'Second attempt message.'
        ]);
        $response->assertRedirect(route('alumni.show', $alumni));
        $response->assertSessionHasErrors(['error']);

        // 3. Mark request as 'accepted' -> duplicate check still blocks
        $request1->update(['status' => 'accepted']);
        $response = $this->actingAs($student)->post(route('mentorships.store', $alumni), [
            'message' => 'Third attempt message.'
        ]);
        $response->assertRedirect(route('alumni.show', $alumni));
        $response->assertSessionHasErrors(['error']);

        // 4. Mark request as 'rejected' -> duplicate check allows new submission
        $request1->update(['status' => 'rejected']);
        $response = $this->actingAs($student)->post(route('mentorships.store', $alumni), [
            'message' => 'Resubmitted message details after rejection.'
        ]);
        $response->assertRedirect(route('alumni.show', $alumni));
        
        $this->assertDatabaseHas('mentorships', [
            'student_id' => $student->id,
            'mentor_id' => $alumni->id,
            'message' => 'Resubmitted message details after rejection.',
            'status' => 'pending',
        ]);
    }

    /**
     * Test validation rules for mentorship creation.
     *
     * @return void
     */
    public function test_mentorship_message_validations(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        // Empty message fails
        $response = $this->actingAs($student)->post(route('mentorships.store', $alumni), ['message' => '']);
        $response->assertSessionHasErrors(['message']);

        // Message too long (max 1000) fails
        $response = $this->actingAs($student)->post(route('mentorships.store', $alumni), [
            'message' => str_repeat('a', 1001)
        ]);
        $response->assertSessionHasErrors(['message']);
    }
}
