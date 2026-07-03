<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class DiscussionController
 *
 * Handles creation, validation, storage, modification, and deletion of community discussions.
 * Restricts access to students and verified alumni.
 *
 * @package App\Http\Controllers
 */
class DiscussionController extends Controller
{
    /**
     * Show the form for creating a new discussion.
     * Accessible by students and verified alumni.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $user = auth()->user();

        // Enforce role authorization
        if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        return view('discussions.create');
    }

    /**
     * Store a newly created discussion in database.
     * Accessible by students and verified alumni.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        // Enforce role authorization
        if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // Validate form attributes
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:Career,Higher Studies,Programming,Internship,Campus Life,General'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Open,Closed'],
        ]);

        Discussion::create([
            'user_id' => $user->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('discussions.my')->with('success', 'Discussion created successfully.');
    }

    /**
     * Show the form for editing the specified discussion.
     * Restricted to discussion author.
     *
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\View\View
     */
    public function edit(Discussion $discussion): View
    {
        $user = auth()->user();

        // Enforce role authorization
        if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // Author ownership restriction
        if ($discussion->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        return view('discussions.edit', [
            'discussion' => $discussion,
        ]);
    }

    /**
     * Update the specified discussion in database.
     * Restricted to discussion author.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Discussion $discussion): RedirectResponse
    {
        $user = auth()->user();

        // Enforce role authorization
        if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // Author ownership restriction
        if ($discussion->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        // Validate updated attributes
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:Career,Higher Studies,Programming,Internship,Campus Life,General'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Open,Closed'],
        ]);

        $discussion->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('discussions.my')->with('success', 'Discussion updated successfully.');
    }

    /**
     * Remove the specified discussion from database.
     * Restricted to discussion author.
     *
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Discussion $discussion): RedirectResponse
    {
        $user = auth()->user();

        // Enforce role authorization
        if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // Author ownership restriction
        if ($discussion->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $discussion->delete();

        return redirect()->route('discussions.my')->with('success', 'Discussion deleted successfully.');
    }

    /**
     * Display a listing of discussions created by the logged-in user.
     * Accessible by students and verified alumni.
     *
     * @return \Illuminate\View\View
     */
    public function myDiscussions(): View
    {
        $user = auth()->user();

        // Enforce role authorization
        if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // Retrieve only own discussions, newest first
        $discussions = Discussion::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('discussions.my-discussions', [
            'discussions' => $discussions,
        ]);
    }
}
