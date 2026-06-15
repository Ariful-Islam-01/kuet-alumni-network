<?php

namespace Tests\Unit;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class ProfileTest
 *
 * Unit tests verifying Profile model, relationships, factories, and accessors.
 *
 * @package Tests\Unit
 */
class ProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that User possesses a one-to-one relationship with Profile.
     *
     * @return void
     */
    public function test_user_has_one_profile_relationship(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);

        $this->assertNotNull($user->profile);
        $this->assertEquals($profile->id, $user->profile->id);
    }

    /**
     * Test that Profile belongs to a User.
     *
     * @return void
     */
    public function test_profile_belongs_to_user_relationship(): void
    {
        $profile = Profile::factory()->create();

        $this->assertNotNull($profile->user);
        $this->assertInstanceOf(User::class, $profile->user);
    }

    /**
     * Test that User deletion cascades and deletes the associated Profile.
     *
     * @return void
     */
    public function test_profile_is_deleted_when_associated_user_is_deleted(): void
    {
        $user = User::factory()->create();
        $profile = Profile::factory()->create(['user_id' => $user->id]);

        $this->assertDatabaseHas('profiles', ['id' => $profile->id]);

        // Delete user
        $user->delete();

        // Assert profile was cascade-deleted
        $this->assertDatabaseMissing('profiles', ['id' => $profile->id]);
    }

    /**
     * Test that ProfileFactory populates all schema properties.
     *
     * @return void
     */
    public function test_profile_factory_populates_all_columns(): void
    {
        $profile = Profile::factory()->create();

        $this->assertNotNull($profile->phone);
        $this->assertNotNull($profile->department);
        $this->assertNotNull($profile->batch);
        $this->assertNotNull($profile->graduation_year);
        $this->assertNotNull($profile->company);
        $this->assertNotNull($profile->designation);
        $this->assertNotNull($profile->bio);
        $this->assertNotNull($profile->skills);
        $this->assertNotNull($profile->linkedin_url);
        $this->assertNotNull($profile->github_url);
        $this->assertNotNull($profile->address);
    }

    /**
     * Test that the profile photo URL resolves to public asset url or default fallback.
     *
     * @return void
     */
    public function test_profile_photo_url_accessor_resolves_correctly(): void
    {
        // 1. Without photo set: should return default fallback
        $profileWithoutPhoto = Profile::factory()->create(['profile_photo' => null]);
        $this->assertEquals(asset('images/default-avatar.png'), $profileWithoutPhoto->profile_photo_url);

        // 2. With photo set: should return storage resolved path
        $profileWithPhoto = Profile::factory()->create(['profile_photo' => 'profile-photos/my-photo.jpg']);
        $this->assertEquals(asset('storage/profile-photos/my-photo.jpg'), $profileWithPhoto->profile_photo_url);
    }
}
