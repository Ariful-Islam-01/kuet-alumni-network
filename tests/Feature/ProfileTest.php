<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Class ProfileTest
 *
 * Feature tests for Professional Profile CRUD functionality in KUET Alumni Network.
 * Verifies profile page render, automatic first-access creation, updating fields, validation rules,
 * and profile photo upload and deletion workflows.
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

    /**
     * Test that a profile photo can be successfully uploaded and stored.
     *
     * @return void
     */
    public function test_profile_photo_can_be_uploaded(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $profile = $user->profile()->firstOrCreate([]);

        // Use UploadedFile::fake()->create() to bypass the local GD extension requirement
        $photo = UploadedFile::fake()->create('profile.jpg', 500, 'image/jpeg');

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.update'), [
                'profile_photo' => $photo,
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('profile.show'));

        $profile->refresh();
        $this->assertNotNull($profile->profile_photo);
        
        // Assert file exists in the fake storage
        Storage::disk('public')->assertExists($profile->profile_photo);
    }

    /**
     * Test that previous profile photo is deleted from storage when a new one is uploaded.
     *
     * @return void
     */
    public function test_old_profile_photo_is_deleted_when_replaced(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $profile = $user->profile()->firstOrCreate([]);

        // Upload first photo
        $photo1 = UploadedFile::fake()->create('photo1.jpg', 200, 'image/jpeg');
        $this->actingAs($user)->patch(route('profile.update'), [
            'profile_photo' => $photo1,
        ]);
        
        $profile->refresh();
        $oldPhotoPath = $profile->profile_photo;
        Storage::disk('public')->assertExists($oldPhotoPath);

        // Upload second photo to replace the first
        $photo2 = UploadedFile::fake()->create('photo2.jpg', 300, 'image/jpeg');
        $this->actingAs($user)->patch(route('profile.update'), [
            'profile_photo' => $photo2,
        ]);

        $profile->refresh();
        $newPhotoPath = $profile->profile_photo;

        // Assert new photo exists, but old photo is deleted from storage
        Storage::disk('public')->assertExists($newPhotoPath);
        Storage::disk('public')->assertMissing($oldPhotoPath);
    }

    /**
     * Test that profile photo validation rejects invalid extensions or oversized files.
     *
     * @return void
     */
    public function test_profile_photo_validation_rejects_invalid_files(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        // 1. Test invalid file extension (e.g., pdf)
        $invalidExtension = UploadedFile::fake()->create('document.pdf', 500, 'application/pdf');
        $response = $this
            ->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'profile_photo' => $invalidExtension,
            ]);

        $response->assertSessionHasErrors(['profile_photo']);

        // 2. Test file size exceeding 2MB (e.g., 2500 KB)
        $oversizedPhoto = UploadedFile::fake()->create('large_photo.jpg', 2500, 'image/jpeg');
        $response = $this
            ->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'profile_photo' => $oversizedPhoto,
            ]);

        $response->assertSessionHasErrors(['profile_photo']);
    }
}
