<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class JobApplication
 *
 * Represents an application submitted by a student for a job or internship.
 *
 * @property int $id
 * @property int $job_id
 * @property int $student_id
 * @property string|null $cover_letter
 * @property string|null $resume_path
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @package App\Models
 */
class JobApplication extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_id',
        'student_id',
        'cover_letter',
        'resume_path',
        'status',
    ];

    /**
     * Get the job posting this application is submitted for.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job(): BelongsTo
    {
        // A job application belongs to a single job posting.
        return $this->belongsTo(Job::class, 'job_id');
    }

    /**
     * Get the student (user) who submitted this application.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function student(): BelongsTo
    {
        // A job application belongs to a single student user.
        return $this->belongsTo(User::class, 'student_id');
    }
}
