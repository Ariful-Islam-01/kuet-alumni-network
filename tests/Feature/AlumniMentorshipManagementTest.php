<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mentorship;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class AlumniMentorshipManagementTest
 *
 * Feature tests for Alumni Mentorship Management.
 * Verifies verified alumni status updates, access controls, status validation bounds, and active mentees filter.
 *
 * @package Tests\Feature
 */
class AlumniMentorshipManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guest users cannot access any alumni mentorship management routes.
     *
     * @return void
     */
    public function test_guests_cannot_access_mentor_management(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $mentorship = Mentorship::create([
            'student_id' => User::factory()->create(['role' => User::ROLE_STUDENT])->id,
            'mentor_id' => $alumni->id,
            'message' => 'hi',
            'status' => 'pending',
        ]);

        $this->get(route('mentorships.incoming'))->assertRedirect(route('login'));
        $this->get(route('mentorships.mentees'))->assertRedirect(route('login'));
        $this->patch(route('mentorships.status.update', $mentorship), [])->assertRedirect(route('login'));
    }

    /**
     * Test that non-alumni (Students and Admins) and unverified alumni are denied access.
     *
     * @return void
     */
    public function test_non_alumni_and_unverified_alumni_denied_access(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $unverifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);

        // Incoming requests view access check
        $this->actingAs($student)->get(route('mentorships.incoming'))->assertStatus(403);
        $this->actingAs($admin)->get(route('mentorships.incoming'))->assertStatus(403);
        $this->actingAs($unverifiedAlumni)->get(route('mentorships.incoming'))->assertStatus(403);

        // Active mentees view access check
        $this->actingAs($student)->get(route('mentorships.mentees'))->assertStatus(403);
        $this->actingAs($admin)->get(route('mentorships.mentees'))->assertStatus(403);
        $this->actingAs($unverifiedAlumni)->get(route('mentorships.mentees'))->assertStatus(403);
    }

    /**
     * Test that verified alumni can access incoming requests, update status, and view active mentees.
     *
     * @return void
     */
    public function test_verified_alumni_can_manage_mentorship_relations(): void
    {
        $mentor = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        Profile::create(['user_id' => $student->id, 'department' => 'CSE', 'batch' => '16']);

        $mentorship = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor->id,
            'message' => 'Guide me please.',
            'status' => 'pending',
        ]);

        // 1. Can view incoming requests
        $response = $this->actingAs($mentor)->get(route('mentorships.incoming'));
        $response->assertOk();
        $response->assertSee($student->name);

        // 2. Can update status to Accepted
        $response = $this->actingAs($mentor)->patch(route('mentorships.status.update', $mentorship), [
            'status' => 'Accepted',
        ]);
        $response->assertRedirect();
        $this->assertEquals('accepted', $mentorship->fresh()->status);

        // 3. Can view active mentees
        $response = $this->actingAs($mentor)->get(route('mentorships.mentees'));
        $response->assertOk();
        $response->assertSee($student->name);

        // 4. Update status validation bounds check: invalid value rejected
        $response = $this->actingAs($mentor)->patch(route('mentorships.status.update', $mentorship), [
            'status' => 'Approved',
        ]);
        $response->assertSessionHasErrors(['status']);
    }

    /**
     * Test that mentors cannot manage requests directed to other alumni.
     *
     * @return void
     */
    public function test_mentor_cannot_manage_other_mentor_requests(): void
    {
        $mentor1 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $mentor2 = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $mentorship = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor1->id,
            'message' => 'Guide me please.',
            'status' => 'pending',
        ]);

        // mentor2 cannot update mentor1's request status
        $response = $this->actingAs($mentor2)->patch(route('mentorships.status.update', $mentorship), [
            'status' => 'Accepted',
        ]);
        $response->assertStatus(403);
        $this->assertEquals('pending', $mentorship->fresh()->status);
    }
}
