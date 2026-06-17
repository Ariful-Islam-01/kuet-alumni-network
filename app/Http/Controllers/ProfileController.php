<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

/**
 * Class ProfileController
 *
 * Handles professional profile viewing, editing, and updating for KUET Alumni Network.
 * Supports profile photo uploads and professional information management.
 * Ensures profile is initialized safely on first access.
 *
 * @package App\Http\Controllers
 */
class ProfileController extends Controller
{
    /**
     * Display the authenticated user's professional profile (Read-only view).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        
        // Retrieve or create the profile safely on first access
        $profile = $this->getOrCreateProfile($user);

        return view('profile.show', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    /**
     * Show the form for editing the authenticated user's professional profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        
        // Retrieve or create the profile safely on first access
        $profile = $this->getOrCreateProfile($user);

        return view('profile.edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    /**
     * Update the authenticated user's professional profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        
        // Retrieve or create the profile safely on first access
        $profile = $this->getOrCreateProfile($user);

        // Validation block: validate the 11 professional profile fields and the profile photo.
        // Photo validation matches: image, mimes (jpg, jpeg, png, webp) and max 2 MB (2048 KB).
        $validated = $request->validate([
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:255'],
            'batch' => ['nullable', 'string', 'max:50'],
            'graduation_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'company' => ['nullable', 'string', 'max:255'],
            'designation' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        // Upload logic & Delete logic for profile photo
        if ($request->hasFile('profile_photo')) {
            // Delete the previous photo from storage if it exists (excluding fallback images)
            if ($profile->profile_photo) {
                // Laravel Storage facade to delete old file
                Storage::disk('public')->delete($profile->profile_photo);
            }

            // Store the newly uploaded photo in public storage under the profile-photos directory
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            
            // Merge the stored file path into the validated attributes
            $validated['profile_photo'] = $path;
        }

        // Save update changes to the profile record using Eloquent ORM
        $profile->update($validated);

        return redirect()->route('profile.show')->with('status', 'profile-updated');
    }

    /**
     * Safely retrieves the authenticated user's profile, creating it if it does not exist.
     * Operates without triggering events/observers for direct and predictable initialization.
     *
     * @param  \App\Models\User  $user
     * @return \App\Models\Profile
     */
    protected function getOrCreateProfile(User $user): Profile
    {
        // Check if user has an associated profile record, else create it using firstOrCreate
        return $user->profile()->firstOrCreate([]);
    }
}
