<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Event
 *
 * Represents an alumni or system event.
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $description
 * @property string $venue
 * @property \Illuminate\Support\Carbon $event_date
 * @property \Illuminate\Support\Carbon $registration_deadline
 * @property int $capacity
 * @property string $status
 * @property string|null $banner_image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @package App\Models
 */
class Event extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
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
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'event_date' => 'datetime',
        'registration_deadline' => 'datetime',
    ];

    /**
     * Get the user (organizer) who created the event.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        // An event belongs to an organizer user.
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the registrations for this event.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function registrations(): HasMany
    {
        // An event has many registrations.
        return $this->hasMany(EventRegistration::class, 'event_id');
    }
}
