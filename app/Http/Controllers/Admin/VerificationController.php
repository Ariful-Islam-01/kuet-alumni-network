<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class VerificationController
 *
 * Handles alumni verification workflows for administrator users.
 * Allows administrators to list pending alumni, inspect their professional profiles, and approve or reject them.
 *
 * @package App\Http\Controllers\Admin
 */
class VerificationController extends Controller
{
    /**
     * Display a paginated list of pending alumni profiles awaiting verification.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Retrieve alumni users who are not verified, including their profiles, with 10 records per page.
        $pendingAlumni = User::where('role', User::ROLE_ALUMNI)
            ->where('is_verified', false)
            ->with('profile')
            ->paginate(10);

        return view('admin.verifications.index', [
            'alumni' => $pendingAlumni,
        ]);
    }

    /**
     * Display the read-only details of a specific pending or verified alumni.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(User $user)
    {
        // Enforce that the target user is indeed an alumni
        if (!$user->isAlumni()) {
            abort(404, 'User is not an alumni.');
        }

        // Initialize or fetch the profile safely
        $profile = $user->profile()->firstOrCreate([]);

        return view('admin.verifications.show', [
            'alumni' => $user,
            'profile' => $profile,
        ]);
    }

    /**
     * Approve the alumni verification request.
     * Updates users.is_verified = true without modifying role or status.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(User $user): RedirectResponse
    {
        // Enforce that the target user is indeed an alumni
        if (!$user->isAlumni()) {
            abort(404, 'User is not an alumni.');
        }

        // Verification logic: Set verified flag to true. Preserve role and status.
        $user->update([
            'is_verified' => true,
        ]);

        // Send approval notification to alumni
        \App\Models\Notification::send(
            $user->id,
            __('Account Approved'),
            __('Your alumni verification request has been approved by the administrator.'),
            'success',
            \App\Models\User::class,
            $user->id
        );

        return redirect()->route('admin.verifications.index')
            ->with('status', 'success')
            ->with('message', __('Alumni ' . $user->name . ' has been approved successfully.'));
    }

    /**
     * Reject the alumni verification request.
     * Updates users.is_verified = false without modifying role or status.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject(User $user): RedirectResponse
    {
        // Enforce that the target user is indeed an alumni
        if (!$user->isAlumni()) {
            abort(404, 'User is not an alumni.');
        }

        // Verification logic: Set verified flag to false. Preserve role and status.
        $user->update([
            'is_verified' => false,
        ]);

        return redirect()->route('admin.verifications.index')
            ->with('status', 'danger')
            ->with('message', __('Alumni ' . $user->name . ' has been rejected.'));
    }
}
