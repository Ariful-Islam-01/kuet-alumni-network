<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class DashboardRedirectTest
 *
 * Verifies centralized role-based dashboard rendering on /dashboard.
 *
 * @package Tests\Feature
 */
class DashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that an admin user directly loads the admin dashboard view.
     *
     * @return void
     */
    public function test_admin_redirected_to_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewIs('dashboard.admin');
    }

    /**
     * Test that a student user directly loads the student dashboard view.
     *
     * @return void
     */
    public function test_student_redirected_to_student_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertViewIs('dashboard.student');
    }

    /**
     * Test that a verified alumni directly loads the alumni dashboard view.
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

        $response->assertOk();
        $response->assertViewIs('dashboard.alumni');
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

        // Follow redirect
        $follow = $this->actingAs($user)->get(route('verification.pending'));
        $follow->assertOk();
        $follow->assertViewIs('auth.pending-verification');
    }
}
