<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;


/**
 * Class Profile
 *
 * Represents an alumni or student professional profile record.
 *
 * @package App\Models
 */
class Profile extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'profile_photo',
        'phone',
        'department',
        'batch',
        'graduation_year',
        'company',
        'designation',
        'bio',
        'skills',
        'linkedin_url',
        'github_url',
        'address',
    ];

    /**
     * Get the user that owns the professional profile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        // Define relation: profile belongs to one user
        return $this->belongsTo(User::class);
    }

    /**
     * Get the resolved URL path of the profile photo.
     *
     * @return string
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        // Return resolved url if profile photo is uploaded; otherwise default fallback avatar
        if ($this->profile_photo) {
            return Storage::disk('public')->url($this->profile_photo);
        }

        return asset('images/default-avatar.png');
    }
}
