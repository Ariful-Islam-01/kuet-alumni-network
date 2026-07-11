<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class LiveSearchTest
 *
 * Feature tests verifying that live search containers and scripts render across Alumni, Jobs, and Knowledge Hub views.
 *
 * @package Tests\Feature
 */
class LiveSearchTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test alumni directory page renders live search input and script.
     *
     * @return void
     */
    public function test_alumni_directory_renders_live_search(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/alumni');
        $response->assertOk();
        $response->assertSee('id="search"', false);
        $response->assertSee('id="alumni-results-wrapper"', false);
        $response->assertSee('performLiveSearch');
    }

    /**
     * Test job board page renders live search input and script.
     *
     * @return void
     */
    public function test_job_board_renders_live_search(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/jobs');
        $response->assertOk();
        $response->assertSee('id="job-search"', false);
        $response->assertSee('id="job-results-wrapper"', false);
        $response->assertSee('performJobSearch');
    }

    /**
     * Test knowledge hub page renders live search input and script.
     *
     * @return void
     */
    public function test_knowledge_hub_renders_live_search(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/knowledge');
        $response->assertOk();
        $response->assertSee('id="knowledge-search"', false);
        $response->assertSee('id="knowledge-results-wrapper"', false);
        $response->assertSee('performKnowledgeSearch');
    }
}
