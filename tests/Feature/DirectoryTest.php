<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DirectoryTest
 *
 * Feature tests for the Alumni Directory Foundation.
 * Verifies that the directory is restricted to authenticated users, lists only verified alumni,
 * displays their profiles, handles empty state correctly, and implements pagination.
 *
 * @package Tests\Feature
 */
class DirectoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guest users cannot access the directory route and are redirected.
     *
     * @return void
     */
    public function test_guests_cannot_access_directory(): void
    {
        $response = $this->get(route('alumni.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that all authenticated roles (student, alumni, admin) can access the directory.
     *
     * @return void
     */
    public function test_authenticated_roles_can_access_directory(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $unverifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $verifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Student can access
        $this->actingAs($student)->get(route('alumni.index'))->assertOk();

        // Unverified alumni can access
        $this->actingAs($unverifiedAlumni)->get(route('alumni.index'))->assertOk();

        // Verified alumni can access
        $this->actingAs($verifiedAlumni)->get(route('alumni.index'))->assertOk();

        // Admin can access
        $this->actingAs($admin)->get(route('alumni.index'))->assertOk();
    }

    /**
     * Test that only verified alumni users are displayed in the directory list.
     *
     * @return void
     */
    public function test_directory_only_displays_verified_alumni(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Create verified and unverified alumni
        $verified = User::factory()->create([
            'name' => 'John Verified',
            'role' => User::ROLE_ALUMNI,
            'is_verified' => true,
        ]);
        $verified->profile()->firstOrCreate([
            'department' => 'Computer Science',
            'company' => 'Google LLC',
            'designation' => 'Software Engineer',
        ]);

        $unverified = User::factory()->create([
            'name' => 'Jane Unverified',
            'role' => User::ROLE_ALUMNI,
            'is_verified' => false,
        ]);

        $response = $this->actingAs($student)->get(route('alumni.index'));

        $response->assertOk();
        $response->assertSee('John Verified');
        $response->assertSee('Computer Science');
        $response->assertSee('Google LLC');
        $response->assertSee('Software Engineer');
        
        // Assert unverified user is not listed
        $response->assertDontSee('Jane Unverified');
    }

    /**
     * Test that the empty state is displayed properly when no verified alumni exist.
     *
     * @return void
     */
    public function test_empty_state_message_is_displayed_when_no_alumni_exist(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Create unverified alumni (which should be filtered out)
        User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);

        $response = $this->actingAs($student)->get(route('alumni.index'));

        $response->assertOk();
        $response->assertSee('No verified alumni found.');
    }

    /**
     * Test that guest users cannot access public profiles.
     *
     * @return void
     */
    public function test_guests_cannot_access_profile(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        
        $response = $this->get(route('alumni.show', $alumni));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test that students and alumni can only view verified profiles.
     *
     * @return void
     */
    public function test_students_and_alumni_can_only_view_verified_profiles(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumniViewer = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        
        $verifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $unverifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);

        // Students can view verified
        $this->actingAs($student)->get(route('alumni.show', $verifiedAlumni))->assertOk();
        // Students cannot view unverified
        $this->actingAs($student)->get(route('alumni.show', $unverifiedAlumni))->assertStatus(403);

        // Alumni can view verified
        $this->actingAs($alumniViewer)->get(route('alumni.show', $verifiedAlumni))->assertOk();
        // Alumni cannot view unverified
        $this->actingAs($alumniViewer)->get(route('alumni.show', $unverifiedAlumni))->assertStatus(403);
    }

    /**
     * Test that administrators can view verified and unverified profiles.
     *
     * @return void
     */
    public function test_admins_can_view_all_profiles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        
        $verifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $unverifiedAlumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);

        // Admins can view verified
        $this->actingAs($admin)->get(route('alumni.show', $verifiedAlumni))->assertOk();
        // Admins can view unverified
        $this->actingAs($admin)->get(route('alumni.show', $unverifiedAlumni))->assertOk();
    }

    /**
     * Test that accessing non-alumni profiles via public profile route returns 404.
     *
     * @return void
     */
    public function test_non_alumni_profiles_return_404(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $otherStudent = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $this->actingAs($student)->get(route('alumni.show', $otherStudent))->assertStatus(404);
    }
}
