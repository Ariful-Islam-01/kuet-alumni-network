<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Job
 *
 * Represents a job or internship posting in the system.
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $company
 * @property string|null $location
 * @property string $employment_type
 * @property string $job_type
 * @property string $description
 * @property string|null $requirements
 * @property string|null $application_deadline
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @package App\Models
 */
class Job extends Model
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
        'company',
        'location',
        'employment_type',
        'job_type',
        'description',
        'requirements',
        'application_deadline',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'application_deadline' => 'date',
    ];

    /**
     * Get the user (alumni/admin/creator) who posted this job.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        // A job belongs to a single creator/user.
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the applications submitted for this job.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function applications(): HasMany
    {
        // A job can receive multiple job applications.
        return $this->hasMany(JobApplication::class, 'job_id');
    }
}
