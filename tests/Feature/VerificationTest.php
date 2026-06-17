<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class VerificationTest
 *
 * Feature tests for the Alumni Verification Workflow in KUET Alumni Network.
 * Verifies that verification lists, profile details, approval and rejection actions are protected
 * and work correctly for authorized administrators.
 *
 * @package Tests\Feature
 */
class VerificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guest users and non-admin users cannot access verification routes.
     *
     * @return void
     */
    public function test_non_admins_cannot_access_verification_routes(): void
    {
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);

        // 1. Guest access to index is redirected to login
        $this->get(route('admin.verifications.index'))->assertRedirect(route('login'));

        // 2. Student access to index gets 403 Forbidden
        $this->actingAs($student)->get(route('admin.verifications.index'))->assertStatus(403);

        // 3. Alumni access to index gets 403 Forbidden
        $this->actingAs($alumni)->get(route('admin.verifications.index'))->assertStatus(403);
    }

    /**
     * Test that administrators can view the pending alumni verification list.
     *
     * @return void
     */
    public function test_admin_can_view_verification_list(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $pendingAlumni = User::factory()->create(['name' => 'John Alumni', 'role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $verifiedAlumni = User::factory()->create(['name' => 'Jane Verified', 'role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $response = $this->actingAs($admin)->get(route('admin.verifications.index'));

        $response->assertOk();
        $response->assertSee('John Alumni');
        $response->assertDontSee('Jane Verified'); // verified alumni shouldn't be listed in the pending view
    }

    /**
     * Test that administrators can view the read-only details of an alumni profile.
     *
     * @return void
     */
    public function test_admin_can_view_alumni_details(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);
        $profile = $alumni->profile()->firstOrCreate([
            'company' => 'Kuet Tech Corp',
            'designation' => 'Lead Developer',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.verifications.show', $alumni));

        $response->assertOk();
        $response->assertSee($alumni->name);
        $response->assertSee('Kuet Tech Corp');
        $response->assertSee('Lead Developer');
    }

    /**
     * Test that administrators can approve an alumni user.
     *
     * @return void
     */
    public function test_admin_can_approve_alumni(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => false]);

        $response = $this->actingAs($admin)->post(route('admin.verifications.approve', $alumni));

        $response->assertRedirect(route('admin.verifications.index'));
        $this->assertTrue($alumni->fresh()->isVerified());
    }

    /**
     * Test that administrators can reject an alumni user.
     *
     * @return void
     */
    public function test_admin_can_reject_alumni(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $response = $this->actingAs($admin)->post(route('admin.verifications.reject', $alumni));

        $response->assertRedirect(route('admin.verifications.index'));
        $this->assertFalse($alumni->fresh()->isVerified());
    }
}
