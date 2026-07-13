<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class EventController
 *
 * Handles Event CRUD, banner uploads, and listing.
 * Restricts management to verified Alumni and Administrators.
 *
 * @package App\Http\Controllers
 */
class EventController extends Controller
{
    /**
     * Display a listing of upcoming public events.
     * Accessible by all authenticated roles.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Display ONLY upcoming events, ordered by event date ascending.
        $events = Event::where('status', 'Upcoming')
            ->with('user.profile')
            ->orderBy('event_date', 'asc')
            ->paginate(12);

        return view('events.index', [
            'events' => $events,
        ]);
    }

    /**
     * Display the specified event details.
     * Accessible by all authenticated roles.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\View\View
     */
    public function show(Event $event): View
    {
        $event->load('user.profile');

        return view('events.show', [
            'event' => $event,
        ]);
    }

    /**
     * Show the form for creating a new event.
     * Restricted to verified Alumni and Administrators.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $user = auth()->user();

        // Enforce organizer permissions
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized. Only verified alumni and administrators can create events.');
        }

        return view('events.create');
    }

    /**
     * Store a newly created event in storage.
     * Restricted to verified Alumni and Administrators.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        // Enforce organizer permissions
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // Validate event parameters
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'event_date' => ['required', 'date', 'after:now'],
            'registration_deadline' => ['required', 'date', 'before:event_date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', 'in:Upcoming,Completed,Cancelled'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Handle banner file upload if present
        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $bannerPath = $request->file('banner_image')->store('event-banners', 'public');
        }

        Event::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'venue' => $validated['venue'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'event_date' => $validated['event_date'],
            'registration_deadline' => $validated['registration_deadline'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
            'banner_image' => $bannerPath,
        ]);

        return redirect()->route('events.my')->with('success', 'Event created successfully.');
    }

    /**
     * Show the form for editing the specified event.
     * Restricted to the organizer owner or Administrators.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\View\View
     */
    public function edit(Event $event): View
    {
        $user = auth()->user();

        // Enforce permissions: Admin or owner organizer
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        if (!$user->isAdmin() && $event->user_id !== $user->id) {
            abort(403, 'Unauthorized. You cannot edit another organizer\'s event.');
        }

        return view('events.edit', [
            'event' => $event,
        ]);
    }

    /**
     * Update the specified event in storage.
     * Restricted to the organizer owner or Administrators.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        $user = auth()->user();

        // Enforce permissions: Admin or owner organizer
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        if (!$user->isAdmin() && $event->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        // Validate updated parameters
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'event_date' => ['required', 'date', 'after:now'],
            'registration_deadline' => ['required', 'date', 'before:event_date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'string', 'in:Upcoming,Completed,Cancelled'],
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Handle banner update (delete old banner file on replace)
        if ($request->hasFile('banner_image')) {
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $event->banner_image = $request->file('banner_image')->store('event-banners', 'public');
        }

        $event->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'venue' => $validated['venue'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'event_date' => $validated['event_date'],
            'registration_deadline' => $validated['registration_deadline'],
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('events.my')->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event from storage.
     * Restricted to the organizer owner or Administrators.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Event $event): RedirectResponse
    {
        $user = auth()->user();

        // Enforce permissions: Admin or owner organizer
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        if (!$user->isAdmin() && $event->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        // Delete the banner image from disk if it exists
        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }

        $event->delete();

        return redirect()->route('events.my')->with('success', 'Event deleted successfully.');
    }

    /**
     * Display a list of events created by the logged-in organizer.
     * Restricted to verified Alumni and Administrators.
     *
     * @return \Illuminate\View\View
     */
    public function myEvents(): View
    {
        $user = auth()->user();

        // Enforce permissions
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized. Only organizers can access their managed events.');
        }

        // Retrieve only own events, sorted newest first
        $events = Event::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('events.my-events', [
            'events' => $events,
        ]);
    }

    /**
     * Display a listing of participants registered for the specified event.
     * Restricted to the event organizer owner or Administrators.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\View\View
     */
    public function participants(Event $event): View
    {
        $user = auth()->user();

        // 1. Role validation: Students cannot view participants list.
        if ($user->isStudent()) {
            abort(403, 'Unauthorized. Students cannot view the event participants list.');
        }

        // 2. Verified Alumni: May view participants of ONLY their own events.
        if (!$user->isAdmin() && $event->user_id !== $user->id) {
            abort(403, 'Unauthorized. You cannot view participants of another organizer\'s event.');
        }

        // 3. Query participants using existing EventRegistration model and eager load profile relationships
        $registrations = $event->registrations()
            ->with(['user.profile'])
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        // Calculate dynamic summary stats
        $totalRegistrations = $event->registrations()->count();
        $capacity = $event->capacity;
        $remainingSeats = max(0, $capacity - $totalRegistrations);

        return view('events.participants', [
            'event' => $event,
            'registrations' => $registrations,
            'totalRegistrations' => $totalRegistrations,
            'capacity' => $capacity,
            'remainingSeats' => $remainingSeats,
        ]);
    }
}
