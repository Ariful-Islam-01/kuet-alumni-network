<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class EventRegistrationController
 *
 * Handles event registrations, enforces deadlines, capacity limits, role authorizations, and duplicate prevention.
 *
 * @package App\Http\Controllers
 */
class EventRegistrationController extends Controller
{
    /**
     * Store a new event registration in the database.
     * Enforces capacity limits, deadlines, duplicate protections, and user roles.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(\Illuminate\Http\Request $request, Event $event): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = auth()->user();

        // 1. Role verification: Admins cannot register for events.
        if ($user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Administrators cannot register for events.'], 403);
            }
            abort(403, 'Administrators cannot register for events.');
        }

        // 2. Verified Alumni: Only verified alumni can register.
        if ($user->isAlumni() && !$user->isVerified()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Only verified alumni can register for events.'], 403);
            }
            abort(403, 'Only verified alumni can register for events.');
        }

        // 3. Organizer restriction: Users cannot register for their own events.
        if ($event->user_id === $user->id) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'You cannot register for your own event.'], 403);
            }
            abort(403, 'You cannot register for your own event.');
        }

        // 4. Event status rule: Event must be 'Upcoming'.
        if ($event->status !== 'Upcoming') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'This event is not open for registration.'], 422);
            }
            return redirect()->back()->withErrors([
                'error' => 'This event is not open for registration.'
            ]);
        }

        // 5. Deadline check: Current time must be before registration deadline.
        if (now()->greaterThanOrEqualTo($event->registration_deadline)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'The registration deadline has passed.'], 422);
            }
            return redirect()->back()->withErrors([
                'error' => 'The registration deadline has passed.'
            ]);
        }

        // 6. Capacity check: Event current registrations must be less than capacity.
        $registrationsCount = $event->registrations()->count();
        if ($registrationsCount >= $event->capacity) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'This event is fully booked.'], 422);
            }
            return redirect()->back()->withErrors([
                'error' => 'This event is fully booked.'
            ]);
        }

        // 7. Duplicate protection: User cannot register multiple times.
        $alreadyRegistered = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyRegistered) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'You are already registered for this event.'], 422);
            }
            return redirect()->back()->withErrors([
                'error' => 'You are already registered for this event.'
            ]);
        }

        // Create the registration connection record
        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
        ]);

        // Send successful event registration notification to user
        \App\Models\Notification::send(
            $user->id,
            __('Event Registration Successful'),
            __('You have registered for the event: :title successfully.', ['title' => $event->title]),
            'success',
            EventRegistration::class,
            $registration->id
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('You have successfully registered for the event.'),
            ]);
        }

        return redirect()->route('events.show', $event)->with('success', 'You have successfully registered for the event.');
    }

    /**
     * Display the authenticated student or alumni's registered events.
     * Restricted to Student and Alumni roles (Admins blocked).
     *
     * @return \Illuminate\View\View
     */
    public function myRegistrations(): View
    {
        $user = auth()->user();

        // Enforce role permission: Admins cannot view registrations dashboard
        if ($user->isAdmin()) {
            abort(403, 'Administrators cannot register or view event registrations.');
        }

        // Retrieve registrations submitted by this user, sorted newest first
        $registrations = EventRegistration::where('user_id', $user->id)
            ->with(['event.user.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('events.my-registrations', [
            'registrations' => $registrations,
        ]);
    }
}
