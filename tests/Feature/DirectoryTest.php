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

    /**
     * Test directory search functionality matches across name, department, batch, grad year, company, and designation.
     *
     * @return void
     */
    public function test_directory_search_functionality(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Create verified alumni with different profile records
        $alumni1 = User::factory()->create(['name' => 'Alice Dev', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni1->profile()->firstOrCreate([
            'department' => 'CSE',
            'batch' => '2k16',
            'graduation_year' => 2020,
            'company' => 'Google LLC',
            'designation' => 'Software Engineer',
        ]);

        $alumni2 = User::factory()->create(['name' => 'Bob Designer', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2->profile()->firstOrCreate([
            'department' => 'EEE',
            'batch' => '2k15',
            'graduation_year' => 2019,
            'company' => 'Intel',
            'designation' => 'Hardware Designer',
        ]);

        // 1. Search by name 'Alice'
        $response = $this->actingAs($student)->get(route('alumni.index', ['search' => 'Alice']));
        $response->assertSee('Alice Dev');
        $response->assertDontSee('Bob Designer');

        // 2. Search by department 'EEE'
        $response = $this->actingAs($student)->get(route('alumni.index', ['search' => 'EEE']));
        $response->assertSee('Bob Designer');
        $response->assertDontSee('Alice Dev');

        // 3. Search by company 'Google'
        $response = $this->actingAs($student)->get(route('alumni.index', ['search' => 'Google']));
        $response->assertSee('Alice Dev');
        $response->assertDontSee('Bob Designer');

        // 4. Search by designation 'Hardware'
        $response = $this->actingAs($student)->get(route('alumni.index', ['search' => 'Hardware']));
        $response->assertSee('Bob Designer');
        $response->assertDontSee('Alice Dev');
    }

    /**
     * Test directory filter dropdown selections.
     *
     * @return void
     */
    public function test_directory_filter_functionality(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $alumni1 = User::factory()->create(['name' => 'Alice Dev', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni1->profile()->firstOrCreate([
            'department' => 'CSE',
            'batch' => '2k16',
            'graduation_year' => 2020,
            'company' => 'Google LLC',
        ]);

        $alumni2 = User::factory()->create(['name' => 'Bob Designer', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2->profile()->firstOrCreate([
            'department' => 'EEE',
            'batch' => '2k15',
            'graduation_year' => 2019,
            'company' => 'Intel',
        ]);

        // Filter by Department 'CSE'
        $response = $this->actingAs($student)->get(route('alumni.index', ['department' => 'CSE']));
        $response->assertSee('Alice Dev');
        $response->assertDontSee('Bob Designer');

        // Filter by Batch '2k15'
        $response = $this->actingAs($student)->get(route('alumni.index', ['batch' => '2k15']));
        $response->assertSee('Bob Designer');
        $response->assertDontSee('Alice Dev');

        // Filter by Graduation Year 2020
        $response = $this->actingAs($student)->get(route('alumni.index', ['graduation_year' => 2020]));
        $response->assertSee('Alice Dev');
        $response->assertDontSee('Bob Designer');

        // Filter by Company 'Intel'
        $response = $this->actingAs($student)->get(route('alumni.index', ['company' => 'Intel']));
        $response->assertSee('Bob Designer');
        $response->assertDontSee('Alice Dev');
    }

    /**
     * Test combining search query and filters together.
     *
     * @return void
     */
    public function test_directory_combined_search_and_filtering(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $alumni1 = User::factory()->create(['name' => 'Alice Dev', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni1->profile()->firstOrCreate([
            'department' => 'CSE',
            'batch' => '2k16',
            'graduation_year' => 2020,
            'company' => 'Google LLC',
        ]);

        $alumni2 = User::factory()->create(['name' => 'Alice Architect', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $alumni2->profile()->firstOrCreate([
            'department' => 'EEE',
            'batch' => '2k15',
            'graduation_year' => 2019,
            'company' => 'Google LLC',
        ]);

        // Search 'Alice' and filter department 'CSE'
        $response = $this->actingAs($student)->get(route('alumni.index', [
            'search' => 'Alice',
            'department' => 'CSE'
        ]));
        $response->assertSee('Alice Dev');
        $response->assertDontSee('Alice Architect');

        // Search with no matching results displays the correct empty state alert
        $response = $this->actingAs($student)->get(route('alumni.index', [
            'search' => 'NonExistentAlumni'
        ]));
        $response->assertSee('No alumni match your search criteria.');
    }

    /**
     * Test search input validation rules.
     *
     * @return void
     */
    public function test_directory_search_validation(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Oversized search query (> 100 characters) should trigger validation error
        $response = $this->actingAs($student)->get(route('alumni.index', [
            'search' => str_repeat('a', 101)
        ]));
        $response->assertSessionHasErrors(['search']);
    }

    /**
     * Test that pagination preserves all active search and filter query strings.
     *
     * @return void
     */
    public function test_directory_pagination_preserves_query_string(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // Create 20 verified alumni members with company 'Google'
        User::factory()->count(20)->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true])->each(function ($user) {
            $user->profile()->firstOrCreate([
                'company' => 'Google',
                'department' => 'CSE',
            ]);
        });

        // Request directory index filtering by company and department
        $response = $this->actingAs($student)->get(route('alumni.index', [
            'company' => 'Google',
            'department' => 'CSE',
            'page' => 2,
        ]));

        $response->assertOk();
        // Assert that the page links in the pagination block preserve the query strings
        $response->assertSee('company=Google');
        $response->assertSee('department=CSE');
    }
}
