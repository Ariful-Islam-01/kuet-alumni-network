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
     * Display a listing of all discussions.
     * Supports optional category filtering.
     * Accessible by guests and authenticated users.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $query = Discussion::with(['user.profile'])
            ->withCount('replies')
            ->orderBy('created_at', 'desc');

        $selectedCategory = $request->query('category');

        // Apply category filter if it matches one of the allowed categories
        if ($selectedCategory && in_array($selectedCategory, ['Career', 'Higher Studies', 'Programming', 'Internship', 'Campus Life', 'General'])) {
            $query->where('category', $selectedCategory);
        }

        $discussions = $query->paginate(15)->withQueryString();

        return view('discussions.index', [
            'discussions' => $discussions,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Display the specified discussion.
     * Accessible by guests and authenticated users.
     *
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\View\View
     */
    public function show(Discussion $discussion): View
    {
        // Eager load discussion creator and replies with their authors
        $discussion->load(['user.profile', 'replies.user.profile']);

        return view('discussions.show', [
            'discussion' => $discussion,
        ]);
    }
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

        // Enforce role authorization or Admin override
        if (!$user->isAdmin()) {
            if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
                abort(403, 'Unauthorized.');
            }

            // Author ownership restriction
            if ($discussion->user_id !== $user->id) {
                abort(403, 'Unauthorized.');
            }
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

        if ($user->isAdmin()) {
            return redirect()->route('admin.discussions.index')->with('success', 'Discussion updated successfully.');
        }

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

        // Enforce role authorization or Admin override
        if (!$user->isAdmin()) {
            if (!($user->isStudent() || ($user->isAlumni() && $user->isVerified()))) {
                abort(403, 'Unauthorized.');
            }

            // Author ownership restriction
            if ($discussion->user_id !== $user->id) {
                abort(403, 'Unauthorized.');
            }
        }

        $discussion->delete();

        if ($user->isAdmin()) {
            return redirect()->route('admin.discussions.index')->with('success', 'Discussion deleted successfully.');
        }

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

    /**
     * Display a listing of all discussions for administration.
     *
     * @return \Illuminate\View\View
     */
    public function adminIndex(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $discussions = Discussion::with(['user.profile'])
            ->withCount('replies')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('discussions.admin-index', [
            'discussions' => $discussions,
        ]);
    }

    /**
     * Show the edit form for any discussion.
     *
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\View\View
     */
    public function adminEdit(Discussion $discussion): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('discussions.edit', [
            'discussion' => $discussion,
        ]);
    }

    /**
     * Update status of discussion (Open / Closed).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Discussion $discussion): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Open,Closed'],
        ]);

        $discussion->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success', 'Discussion status updated successfully.');
    }
}
