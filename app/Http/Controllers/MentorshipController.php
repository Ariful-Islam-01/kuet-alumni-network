<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mentorship;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class MentorshipController
 *
 * Handles creation and submission of mentorship requests.
 * Enforces role restrictions: only students can request mentorship from verified alumni.
 *
 * @package App\Http\Controllers
 */
class MentorshipController extends Controller
{
    /**
     * Show the mentorship request form for a specific verified alumni.
     * Restricted to Students.
     *
     * @param  \App\Models\User  $mentor
     * @return \Illuminate\View\View
     */
    public function create(User $mentor): View
    {
        // Enforce role permission: Only students can request mentorship
        if (!auth()->user()->isStudent()) {
            abort(403, 'Unauthorized. Only students can request mentorship.');
        }

        // Verify that the target mentor exists, is an alumni, and is verified
        if (!$mentor->isAlumni() || !$mentor->isVerified()) {
            abort(404, 'Mentor not found or is not a verified alumni.');
        }

        // Eager load the profile to show details on the form
        $mentor->load('profile');

        // Prevent duplicate active requests (Pending or Accepted)
        $hasActiveRequest = Mentorship::where('student_id', auth()->id())
            ->where('mentor_id', $mentor->id)
            ->whereIn('status', ['pending', 'accepted', 'Pending', 'Accepted'])
            ->exists();

        if ($hasActiveRequest) {
            abort(400, 'You already have an active mentorship request with this mentor.');
        }

        return view('mentorships.create', [
            'mentor' => $mentor,
            'profile' => $mentor->profile,
        ]);
    }

    /**
     * Store a new mentorship request in the database.
     * Restricted to Students.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $mentor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, User $mentor): RedirectResponse
    {
        // Enforce role permission: Only students can request mentorship
        if (!auth()->user()->isStudent()) {
            abort(403, 'Unauthorized.');
        }

        // Verify that the target mentor exists, is an alumni, and is verified
        if (!$mentor->isAlumni() || !$mentor->isVerified()) {
            abort(404, 'Mentor not found or is not a verified alumni.');
        }

        // Prevent duplicate active requests (Pending or Accepted)
        $hasActiveRequest = Mentorship::where('student_id', auth()->id())
            ->where('mentor_id', $mentor->id)
            ->whereIn('status', ['pending', 'accepted', 'Pending', 'Accepted'])
            ->exists();

        if ($hasActiveRequest) {
            return redirect()->route('alumni.show', $mentor)->withErrors([
                'error' => 'You already have an active mentorship request with this mentor.'
            ]);
        }

        // Validate the message (required text with maximum length of 1000 characters)
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        // Create the mentorship request record
        $mentorship = Mentorship::create([
            'student_id' => auth()->id(),
            'mentor_id' => $mentor->id,
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        // Send notification to mentor
        \App\Models\Notification::send(
            $mentor->id,
            __('New Mentorship Request'),
            __(':name has requested mentorship from you.', ['name' => auth()->user()->name]),
            'info',
            Mentorship::class,
            $mentorship->id
        );

        return redirect()->route('alumni.show', $mentor)->with('success', 'Mentorship request submitted successfully.');
    }

    /**
     * Display a listing of mentorship requests submitted by the authenticated student.
     * Restricted to Students.
     *
     * @return \Illuminate\View\View
     */
    public function myRequests(): View
    {
        $user = auth()->user();

        // Enforce role permission: Only authenticated students can access this page
        if (!$user->isStudent()) {
            abort(403, 'Unauthorized. Only students can view their mentorship requests.');
        }

        // Query mentorship requests submitted by the student, ordered by newest first.
        // Eager load the mentor user and their profile to avoid N+1 queries.
        $requests = Mentorship::where('student_id', $user->id)
            ->with(['mentor.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('mentorships.my-requests', [
            'requests' => $requests,
        ]);
    }

    /**
     * Display the incoming mentorship requests sent to the authenticated verified alumni.
     * Restricted to verified Alumni.
     *
     * @return \Illuminate\View\View
     */
    public function incomingRequests(): View
    {
        $user = auth()->user();

        // Enforce role permission: Only verified alumni can access mentorship requests addressed to them.
        if (!$user->isAlumni() || !$user->isVerified()) {
            abort(403, 'Unauthorized. Only verified alumni can manage mentorship requests.');
        }

        // Query incoming mentorship requests addressed to the alumni, ordered by newest first.
        // Eager load the student user and their profile to prevent N+1 queries.
        $requests = Mentorship::where('mentor_id', $user->id)
            ->with(['student.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('mentorships.incoming', [
            'requests' => $requests,
        ]);
    }

    /**
     * Update the status of a specific mentorship request.
     * Restricted to the owner alumni of the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Mentorship  $mentorship
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Mentorship $mentorship): RedirectResponse
    {
        $user = auth()->user();

        // Enforce role permission: Only the verified alumni who is the mentor of this request can manage it.
        if (!$user->isAlumni() || !$user->isVerified() || $mentorship->mentor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        // Validate that status can only be updated to Pending, Accepted, or Rejected (case-insensitive in input)
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Accepted,Rejected,pending,accepted,rejected'],
        ]);

        // Normalize status to lowercase before database save
        $normalizedStatus = strtolower($validated['status']);

        $mentorship->update([
            'status' => $normalizedStatus,
        ]);

        // Send status update notification to the student applicant
        if ($normalizedStatus === 'accepted') {
            \App\Models\Notification::send(
                $mentorship->student_id,
                __('Mentorship Request Accepted'),
                __(':name has accepted your mentorship request.', ['name' => $user->name]),
                'success',
                Mentorship::class,
                $mentorship->id
            );
        } elseif ($normalizedStatus === 'rejected') {
            \App\Models\Notification::send(
                $mentorship->student_id,
                __('Mentorship Request Rejected'),
                __(':name has declined your mentorship request.', ['name' => $user->name]),
                'danger',
                Mentorship::class,
                $mentorship->id
            );
        }

        return redirect()->back()->with('success', 'Mentorship request status updated successfully.');
    }

    /**
     * Display a listing of the active mentees (Accepted mentorship requests).
     * Restricted to verified Alumni.
     *
     * @return \Illuminate\View\View
     */
    public function activeMentees(): View
    {
        $user = auth()->user();

        // Enforce role permission: Only verified alumni can view their active mentees list.
        if (!$user->isAlumni() || !$user->isVerified()) {
            abort(403, 'Unauthorized. Only verified alumni can access this page.');
        }

        // Query active mentorship connections (status = 'accepted'), ordered by newest first.
        // Eager load the student user and their profile details.
        $mentees = Mentorship::where('mentor_id', $user->id)
            ->where('status', 'accepted')
            ->with(['student.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('mentorships.active-mentees', [
            'mentees' => $mentees,
        ]);
    }
}
