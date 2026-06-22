<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Mentorship;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class MentorshipFoundationTest
 *
 * Feature tests for the Mentorship Module Foundation.
 * Asserts database schema structure and Eloquent relationships.
 *
 * @package Tests\Feature
 */
class MentorshipFoundationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify that the mentorships table exists and contains the exact columns.
     *
     * @return void
     */
    public function test_mentorships_table_has_exact_columns_specified_by_msd(): void
    {
        $this->assertTrue(Schema::hasTable('mentorships'));

        $expectedColumns = [
            'id',
            'student_id',
            'mentor_id',
            'message',
            'status',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $column) {
            $this->assertTrue(
                Schema::hasColumn('mentorships', $column),
                "Table 'mentorships' does not have expected column: '{$column}'"
            );
        }

        // Verify there are no extra columns beyond expectation (length of column listing matches expected)
        $actualColumns = Schema::getColumnListing('mentorships');
        $this->assertEquals(count($expectedColumns), count($actualColumns));
    }

    /**
     * Verify Eloquent relationship mappings.
     *
     * @return void
     */
    public function test_mentorship_model_relationships(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $mentor = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $mentorship = Mentorship::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor->id,
            'message' => 'Hello Mentor, please guide me.',
            'status' => 'pending',
        ]);

        // Assert Mentorship belongsTo relationships
        $this->assertInstanceOf(User::class, $mentorship->student);
        $this->assertEquals($student->id, $mentorship->student->id);

        $this->assertInstanceOf(User::class, $mentorship->mentor);
        $this->assertEquals($mentor->id, $mentorship->mentor->id);

        // Assert User hasMany relationships
        $this->assertTrue($student->mentorshipsAsStudent->contains($mentorship));
        $this->assertTrue($mentor->mentorshipsAsMentor->contains($mentorship));
    }
}
