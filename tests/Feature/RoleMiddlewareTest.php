<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Class RoleMiddlewareTest
 *
 * Verifies that AdminMiddleware, StudentMiddleware, and AlumniMiddleware
 * correctly enforce role-based route permissions.
 *
 * @package Tests\Feature
 */
class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Set up temporary test routes protected by our custom middlewares.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Define route paths to verify each custom middleware
        Route::get('/_test/admin', function () {
            return 'admin-accessed';
        })->middleware(['web', 'auth', 'admin']);

        Route::get('/_test/student', function () {
            return 'student-accessed';
        })->middleware(['web', 'auth', 'student']);

        Route::get('/_test/alumni', function () {
            return 'alumni-accessed';
        })->middleware(['web', 'auth', 'alumni']);
    }

    /**
     * Test that AdminMiddleware permits requests from admin users.
     *
     * @return void
     */
    public function test_admin_middleware_allows_admin_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($user)->get('/_test/admin');

        $response->assertOk();
        $response->assertSee('admin-accessed');
    }

    /**
     * Test that AdminMiddleware rejects requests from non-admin users.
     *
     * @return void
     */
    public function test_admin_middleware_denies_non_admin_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->actingAs($user)->get('/_test/admin');

        $response->assertStatus(403);
    }

    /**
     * Test that StudentMiddleware permits requests from student users.
     *
     * @return void
     */
    public function test_student_middleware_allows_student_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $response = $this->actingAs($user)->get('/_test/student');

        $response->assertOk();
        $response->assertSee('student-accessed');
    }

    /**
     * Test that StudentMiddleware rejects requests from non-student users.
     *
     * @return void
     */
    public function test_student_middleware_denies_non_student_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ALUMNI]);

        $response = $this->actingAs($user)->get('/_test/student');

        $response->assertStatus(403);
    }

    /**
     * Test that AlumniMiddleware permits requests from alumni users.
     *
     * @return void
     */
    public function test_alumni_middleware_allows_alumni_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ALUMNI]);

        $response = $this->actingAs($user)->get('/_test/alumni');

        $response->assertOk();
        $response->assertSee('alumni-accessed');
    }

    /**
     * Test that AlumniMiddleware rejects requests from non-alumni users.
     *
     * @return void
     */
    public function test_alumni_middleware_denies_non_alumni_user(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($user)->get('/_test/alumni');

        $response->assertStatus(403);
    }
}
