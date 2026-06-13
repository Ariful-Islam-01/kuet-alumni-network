<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DashboardRedirectTest
 *
 * Verifies post-login redirections and role-based access.
 *
 * @package Tests\Feature
 */
class DashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that an admin user is redirected to the admin dashboard.
     *
     * @return void
     */
    public function test_admin_redirected_to_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    /**
     * Test that a student user is redirected to the student dashboard.
     *
     * @return void
     */
    public function test_student_redirected_to_student_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('student.dashboard', absolute: false));
    }

    /**
     * Test that a verified alumni is redirected to the alumni dashboard.
     *
     * @return void
     */
    public function test_verified_alumni_redirected_to_alumni_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ALUMNI,
            'is_verified' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('alumni.dashboard', absolute: false));
    }

    /**
     * Test that an unverified alumni is redirected to the pending verification notice.
     *
     * @return void
     */
    public function test_unverified_alumni_redirected_to_pending_verification(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ALUMNI,
            'is_verified' => false,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('verification.pending', absolute: false));
    }

    /**
     * Test that an unverified alumni trying to access the alumni dashboard is redirected to pending page.
     *
     * @return void
     */
    public function test_unverified_alumni_cannot_access_alumni_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_ALUMNI,
            'is_verified' => false,
        ]);

        $response = $this->actingAs($user)->get(route('alumni.dashboard'));

        $response->assertRedirect(route('verification.pending'));
    }
}
