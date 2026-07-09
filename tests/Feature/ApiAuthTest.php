<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Class ApiAuthTest
 *
 * Feature tests for REST API Sanctum authentication endpoints:
 * POST /api/login, POST /api/logout, and GET /api/user.
 *
 * @package Tests\Feature
 */
class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login API rejects invalid credentials.
     *
     * @return void
     */
    public function test_login_api_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'testuser@kuet.ac.bd',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'testuser@kuet.ac.bd',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid login credentials.',
                'data' => null,
            ]);
    }

    /**
     * Test login API succeeds with valid credentials and issues token.
     *
     * @return void
     */
    public function test_login_api_succeeds_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'student@kuet.ac.bd',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'student@kuet.ac.bd',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => [
                        'id',
                        'name',
                        'email',
                        'role',
                        'status',
                        'is_verified',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Login successful.',
                'data' => [
                    'user' => [
                        'email' => 'student@kuet.ac.bd',
                        'role' => User::ROLE_STUDENT,
                    ],
                ],
            ]);
    }

    /**
     * Test user endpoint blocks unauthenticated requests.
     *
     * @return void
     */
    public function test_unauthenticated_user_cannot_access_user_endpoint(): void
    {
        $response = $this->getJson('/api/user');
        $response->assertStatus(401);
    }

    /**
     * Test user endpoint returns authenticated user profile with Sanctum token.
     *
     * @return void
     */
    public function test_authenticated_user_can_access_user_endpoint(): void
    {
        $user = User::factory()->create(['email' => 'alumni@kuet.ac.bd']);
        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/user');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Authenticated user profile retrieved successfully.',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'email' => 'alumni@kuet.ac.bd',
                    ],
                ],
            ]);
    }

    /**
     * Test logout API revokes token.
     *
     * @return void
     */
    public function test_logout_api_revokes_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logged out successfully.',
                'data' => null,
            ]);

        // Assert token was revoked
        $this->assertCount(0, $user->fresh()->tokens);
    }
}
