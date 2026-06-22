<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Mentorship
 *
 * Represents a mentorship connection or application request between a student and a mentor.
 *
 * @property int $id
 * @property int $student_id
 * @property int $mentor_id
 * @property string $message
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @package App\Models
 */
class Mentorship extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'mentor_id',
        'message',
        'status',
    ];

    /**
     * Get the student (user) associated with the mentorship relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function student(): BelongsTo
    {
        // A mentorship belongs to a student user.
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the mentor (user) associated with the mentorship relation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mentor(): BelongsTo
    {
        // A mentorship belongs to a mentor user.
        return $this->belongsTo(User::class, 'mentor_id');
    }
}
