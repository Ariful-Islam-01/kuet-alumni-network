<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mentorship;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class StudentMentorshipDashboardTest
 *
 * Feature tests for the Student Mentorship Dashboard requests view.
 * Verifies role authorization boundaries, query order, status tags, and empty states.
 *
 * @package Tests\Feature
 */
class StudentMentorshipDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guests cannot access the dashboard.
     *
     * @return void
     */
    public function test_guests_cannot_access_student_dashboard(): void
    {
        $this->get(route('mentorships.my'))->assertRedirect(route('login'));
    }

    /**
     * Test role-based authorization check. Only students can view this dashboard.
     *
     * @return void
     */
    public function test_only_students_can_access_mentorship_dashboard(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($student)->get(route('mentorships.my'))->assertOk();
        $this->actingAs($alumni)->get(route('mentorships.my'))->assertStatus(403);
        $this->actingAs($admin)->get(route('mentorships.my'))->assertStatus(403);
    }

    /**
     * Test that requests appear in descending order and status tags display correctly.
     *
     * @return void
     */
    public function test_mentorship_dashboard_requests_list_details(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        
        $mentor1 = User::factory()->create(['name' => 'Mentor Alpha', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $mentor2 = User::factory()->create(['name' => 'Mentor Beta', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        Profile::create(['user_id' => $mentor1->id, 'department' => 'CSE']);
        Profile::create(['user_id' => $mentor2->id, 'department' => 'EEE']);

        // Create requests with different creation times
        $req1 = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor1->id,
            'message' => 'First mentorship request text.',
            'status' => 'pending',
        ]);
        $req1->created_at = now()->subDays(2);
        $req1->save();

        $req2 = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor2->id,
            'message' => 'Second mentorship request text.',
            'status' => 'accepted',
        ]);
        $req2->created_at = now();
        $req2->save();

        $response = $this->actingAs($student)->get(route('mentorships.my'));
        $response->assertOk();

        // EEE / Beta (newest) should appear before CSE / Alpha (older) in html ordering
        $response->assertSeeInOrder([
            'Mentor Beta',
            'EEE',
            'Second mentorship request text.',
            'Accepted',
            'Mentor Alpha',
            'CSE',
            'First mentorship request text.',
            'Pending',
        ]);
    }

    /**
     * Test empty-state message when there are no requests.
     *
     * @return void
     */
    public function test_dashboard_displays_empty_state_when_no_requests(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->actingAs($student)->get(route('mentorships.my'));
        $response->assertOk();
        $response->assertSee('You have not requested any mentorships yet.');
    }
}
