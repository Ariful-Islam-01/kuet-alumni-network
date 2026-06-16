<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class ProfileTest
 *
 * Feature tests for Professional Profile CRUD functionality in KUET Alumni Network.
 * Verifies profile page render, automatic first-access creation, updating fields, and validation rules.
 *
 * @package Tests\Feature
 */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the profile view page can be successfully displayed.
     *
     * @return void
     */
    public function test_profile_view_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile.show'));

        $response->assertOk();
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }

    /**
     * Test that the profile edit page can be successfully displayed.
     *
     * @return void
     */
    public function test_profile_edit_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile.edit'));

        $response->assertOk();
        $response->assertSee(__('Update Professional Info'));
    }

    /**
     * Test that a Profile record is automatically and safely created on first access if none exists.
     *
     * @return void
     */
    public function test_profile_is_created_automatically_on_first_access(): void
    {
        $user = User::factory()->create();

        // Ensure user has no profile initially in the database
        $this->assertDatabaseMissing('profiles', [
            'user_id' => $user->id,
        ]);

        // Access the show route
        $response = $this
            ->actingAs($user)
            ->get(route('profile.show'));

        $response->assertOk();

        // Assert profile was created in database
        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
        ]);
        $this->assertNotNull($user->fresh()->profile);
    }

    /**
     * Test that the professional profile fields can be updated successfully.
     *
     * @return void
     */
    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();
        
        // Ensure profile exists or gets created
        $profile = $user->profile()->firstOrCreate([]);

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.update'), [
                'phone' => '01712345678',
                'department' => 'CSE',
                'batch' => '2k16',
                'graduation_year' => 2021,
                'company' => 'Google LLC',
                'designation' => 'Software Engineer',
                'bio' => 'A passionate software architect.',
                'skills' => 'Laravel, PHP, Docker',
                'linkedin_url' => 'https://linkedin.com/in/testuser',
                'github_url' => 'https://github.com/testuser',
                'address' => 'Khulna, Bangladesh',
            ]);

        // Assert session has no validation errors and redirects to show profile
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('profile.show'));

        // Refresh model data and assert database state
        $profile->refresh();
        $this->assertEquals('01712345678', $profile->phone);
        $this->assertEquals('CSE', $profile->department);
        $this->assertEquals('2k16', $profile->batch);
        $this->assertEquals(2021, $profile->graduation_year);
        $this->assertEquals('Google LLC', $profile->company);
        $this->assertEquals('Software Engineer', $profile->designation);
        $this->assertEquals('A passionate software architect.', $profile->bio);
        $this->assertEquals('Laravel, PHP, Docker', $profile->skills);
        $this->assertEquals('https://linkedin.com/in/testuser', $profile->linkedin_url);
        $this->assertEquals('https://github.com/testuser', $profile->github_url);
        $this->assertEquals('Khulna, Bangladesh', $profile->address);
    }

    /**
     * Test that invalid inputs (such as bad URLs) fail validation rules.
     *
     * @return void
     */
    public function test_profile_update_validation_fails_with_invalid_data(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'linkedin_url' => 'not-a-valid-url',
                'github_url' => 'invalid-github',
                'graduation_year' => 1800, // out of range (min: 1900)
            ]);

        // Assert validation errors are present
        $response->assertSessionHasErrors(['linkedin_url', 'github_url', 'graduation_year']);
        $response->assertRedirect(route('profile.edit'));
    }
}
