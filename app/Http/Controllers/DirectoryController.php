<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

/**
 * Class DirectoryController
 *
 * Handles viewing of the verified Alumni Directory.
 * Accessible to all authenticated users (Students, Alumni, and Administrators).
 *
 * @package App\Http\Controllers
 */
class DirectoryController extends Controller
{
    /**
     * Display a paginated listing of verified alumni profiles.
     * Eager loads profile relationship to prevent N+1 queries.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Query verified alumni records and eager load profiles, paginated 15 per page.
        $alumni = User::where('role', User::ROLE_ALUMNI)
            ->where('is_verified', true)
            ->with('profile')
            ->paginate(15);

        return view('alumni.index', [
            'alumni' => $alumni,
        ]);
    }

    /**
     * Display the public profile of a verified alumni.
     * Enforces privacy and role-based viewing rules.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function show(User $user): View
    {
        // Enforce that target user is an alumni
        if (!$user->isAlumni()) {
            abort(404, 'User is not an alumni.');
        }

        // Authorization check: Students and Alumni may only view verified alumni profiles.
        // Admins may view all alumni profiles (verified or unverified).
        $authUser = auth()->user();
        if (!$authUser->isAdmin() && !$user->isVerified()) {
            abort(403, 'Unauthorized. This profile is pending verification.');
        }

        // Initialize or fetch the profile safely
        $profile = $user->profile()->firstOrCreate([]);

        return view('alumni.show', [
            'alumni' => $user,
            'profile' => $profile,
        ]);
    }
}
