<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class ProfileResource
 *
 * Formats user and associated profile details for API output.
 *
 * @package App\Http\Resources
 */
class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $profile = $this->profile;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'is_verified' => (bool) $this->is_verified,
            'profile' => $profile ? [
                'department' => $profile->department,
                'batch' => $profile->batch,
                'graduation_year' => $profile->graduation_year,
                'student_id' => $profile->student_id,
                'phone' => $profile->phone,
                'current_company' => $profile->current_company,
                'designation' => $profile->designation,
                'linkedin_url' => $profile->linkedin_url,
                'github_url' => $profile->github_url,
                'bio' => $profile->bio,
                'photo' => $profile->photo ? asset('storage/' . $profile->photo) : null,
            ] : null,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
