<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 *
 * Represents an authenticated user in the KUET Alumni Network,
 * encapsulating role-based parameters, status flags, and verification states.
 *
 * @package App\Models
 */
class User extends Authenticatable
{
    /**
     * Role constants for User model.
     */
    public const ROLE_STUDENT = 'student';
    public const ROLE_ALUMNI = 'alumni';
    public const ROLE_ADMIN = 'admin';

    /**
     * Status constants for User model.
     */
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'is_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Check if the user has the admin role.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if the user has the student role.
     *
     * @return bool
     */
    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    /**
     * Check if the user has the alumni role.
     *
     * @return bool
     */
    public function isAlumni(): bool
    {
        return $this->role === self::ROLE_ALUMNI;
    }

    /**
     * Check if the user is verified.
     *
     * @return bool
     */
    public function isVerified(): bool
    {
        return (bool) $this->is_verified;
    }

    /**
     * Check if the user is active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Get the professional profile associated with the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profile(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        // Define relation: user has one profile
        return $this->hasOne(Profile::class);
    }

    /**
     * Get the job postings created by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user can create many job postings.
        return $this->hasMany(Job::class, 'user_id');
    }

    /**
     * Get the job applications submitted by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobApplications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user (student) can submit many job applications.
        return $this->hasMany(JobApplication::class, 'student_id');
    }

    /**
     * Get the mentorship relations where this user is the student.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mentorshipsAsStudent(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user (student) can initiate multiple mentorship applications.
        return $this->hasMany(Mentorship::class, 'student_id');
    }

    /**
     * Get the mentorship relations where this user is the mentor.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mentorshipsAsMentor(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user (alumni/mentor) can receive multiple mentorship applications.
        return $this->hasMany(Mentorship::class, 'mentor_id');
    }

    /**
     * Get the events created by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function events(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user can create many events.
        return $this->hasMany(Event::class, 'user_id');
    }

    /**
     * Get the event registrations submitted by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function eventRegistrations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user can register for many events.
        return $this->hasMany(EventRegistration::class, 'user_id');
    }

    /**
     * Get the knowledge posts created by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function knowledgePosts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        // A user can create many knowledge posts.
        return $this->hasMany(KnowledgePost::class, 'user_id');
    }

    /**
     * Get the discussions posted by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function discussions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Discussion::class);
    }

    /**
     * Get the discussion replies posted by this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function discussionReplies(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(DiscussionReply::class);
    }

    /**
     * Get the notifications sent to this user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notifications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
