<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class EventFoundationTest
 *
 * Feature tests for the Event Management foundation.
 * Asserts database schema structure and Eloquent relationships.
 *
 * @package Tests\Feature
 */
class EventFoundationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify that the events table exists and contains only the specified columns.
     *
     * @return void
     */
    public function test_events_table_has_exact_columns_specified_by_msd(): void
    {
        $this->assertTrue(Schema::hasTable('events'));

        $expectedColumns = [
            'id',
            'user_id',
            'title',
            'description',
            'venue',
            'latitude',
            'longitude',
            'event_date',
            'registration_deadline',
            'capacity',
            'status',
            'banner_image',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $column) {
            $this->assertTrue(
                Schema::hasColumn('events', $column),
                "Table 'events' does not have expected column: '{$column}'"
            );
        }

        // Verify there are no extra columns beyond expectations
        $actualColumns = Schema::getColumnListing('events');
        $this->assertEquals(count($expectedColumns), count($actualColumns));
    }

    /**
     * Verify that the event_registrations table exists and contains only the specified columns.
     *
     * @return void
     */
    public function test_event_registrations_table_has_exact_columns_specified_by_msd(): void
    {
        $this->assertTrue(Schema::hasTable('event_registrations'));

        $expectedColumns = [
            'id',
            'event_id',
            'user_id',
            'created_at',
            'updated_at',
        ];

        foreach ($expectedColumns as $column) {
            $this->assertTrue(
                Schema::hasColumn('event_registrations', $column),
                "Table 'event_registrations' does not have expected column: '{$column}'"
            );
        }

        // Verify there are no extra columns beyond expectations
        $actualColumns = Schema::getColumnListing('event_registrations');
        $this->assertEquals(count($expectedColumns), count($actualColumns));
    }

    /**
     * Verify all model relationships for the Event module.
     *
     * @return void
     */
    public function test_event_module_model_relationships(): void
    {
        $organizer = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);
        $registrant = User::factory()->create(['role' => User::ROLE_STUDENT]);

        $event = Event::create([
            'user_id' => $organizer->id,
            'title' => 'KUET CSE Reunion 2026',
            'description' => 'A grand gathering for all KUET CSE Alumni and students.',
            'venue' => 'KUET Auditorium',
            'event_date' => now()->addDays(30),
            'registration_deadline' => now()->addDays(20),
            'capacity' => 200,
            'status' => 'Open',
            'banner_image' => 'event-banners/reunion.jpg',
        ]);

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $registrant->id,
        ]);

        // 1. Event -> belongsTo(User)
        $this->assertInstanceOf(User::class, $event->user);
        $this->assertEquals($organizer->id, $event->user->id);

        // 2. User -> hasMany(Event)
        $this->assertTrue($organizer->events->contains($event));

        // 3. Event -> hasMany(EventRegistration)
        $this->assertInstanceOf(EventRegistration::class, $event->registrations->first());
        $this->assertTrue($event->registrations->contains($registration));

        // 4. EventRegistration -> belongsTo(Event)
        $this->assertInstanceOf(Event::class, $registration->event);
        $this->assertEquals($event->id, $registration->event->id);

        // 5. EventRegistration -> belongsTo(User)
        $this->assertInstanceOf(User::class, $registration->user);
        $this->assertEquals($registrant->id, $registration->user->id);

        // 6. User -> hasMany(EventRegistration)
        $this->assertTrue($registrant->eventRegistrations->contains($registration));
    }
}
