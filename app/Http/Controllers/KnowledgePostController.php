<?php

namespace App\Http\Controllers;

use App\Models\KnowledgePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class KnowledgePostController
 *
 * Handles creation, validation, storage, modification, and deletion of knowledge posts.
 * Restricts access to verified Alumni.
 *
 * @package App\Http\Controllers
 */
class KnowledgePostController extends Controller
{
    /**
     * Display a listing of published knowledge posts.
     * Supports filtering by category query parameter.
     * Accessible by all authenticated users.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Query only published posts
        $query = KnowledgePost::where('status', 'Published')
            ->with('user.profile')
            ->orderBy('created_at', 'desc');

        $selectedCategory = $request->query('category');

        // Apply category filter if valid
        if ($selectedCategory && in_array($selectedCategory, ['Career', 'Interview', 'Success Story', 'University Notice'])) {
            $query->where('category', $selectedCategory);
        }

        $posts = $query->paginate(12)->withQueryString();

        return view('knowledge.index', [
            'posts' => $posts,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Display the specified published knowledge post.
     * Restricted to Published posts only.
     * Accessible by all authenticated users.
     *
     * @param  \App\Models\KnowledgePost  $knowledgePost
     * @return \Illuminate\View\View
     */
    public function show(KnowledgePost $knowledgePost): View
    {
        // Enforce visibility: Draft and Archived posts are not publicly accessible
        if ($knowledgePost->status !== 'Published') {
            abort(403, 'Unauthorized. This post is not published.');
        }

        $knowledgePost->load('user.profile');

        return view('knowledge.show', [
            'post' => $knowledgePost,
        ]);
    }
    /**
     * Show the form for creating a new post.
     * Restricted to verified Alumni.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $user = auth()->user();

        // Enforce verified alumni authorization
        if (!($user->isAlumni() && $user->isVerified())) {
            abort(403, 'Unauthorized. Only verified alumni can publish posts.');
        }

        return view('knowledge.create');
    }

    /**
     * Store a newly created post in storage.
     * Restricted to verified Alumni.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        // Enforce verified alumni authorization
        if (!($user->isAlumni() && $user->isVerified())) {
            abort(403, 'Unauthorized.');
        }

        // Validate form attributes
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:Career,Interview,Success Story,University Notice'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Draft,Published,Archived'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Upload and store post thumbnail image if present
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('knowledge-thumbnails', 'public');
        }

        KnowledgePost::create([
            'user_id' => $user->id,
            'category' => $validated['category'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('knowledge.my')->with('success', 'Knowledge post created successfully.');
    }

    /**
     * Show the form for editing the specified post.
     * Restricted to post author verified alumni.
     *
     * @param  \App\Models\KnowledgePost  $knowledgePost
     * @return \Illuminate\View\View
     */
    public function edit(KnowledgePost $knowledgePost): View
    {
        $user = auth()->user();

        // Enforce verified alumni role
        if (!($user->isAlumni() && $user->isVerified())) {
            abort(403, 'Unauthorized.');
        }

        // Author ownership restriction
        if ($knowledgePost->user_id !== $user->id) {
            abort(403, 'Unauthorized. You cannot edit another author\'s post.');
        }

        return view('knowledge.edit', [
            'post' => $knowledgePost,
        ]);
    }

    /**
     * Update the specified post in storage.
     * Restricted to post author verified alumni or Administrators.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\KnowledgePost  $knowledgePost
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, KnowledgePost $knowledgePost): RedirectResponse
    {
        $user = auth()->user();

        // Admin OR verified Alumni can update
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // If not Admin, must be post author owner
        if (!$user->isAdmin() && $knowledgePost->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        // Validate updated attributes
        $validated = $request->validate([
            'category' => ['required', 'string', 'in:Career,Interview,Success Story,University Notice'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Draft,Published,Archived'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // If a new thumbnail is uploaded, delete the old file first and store new
        if ($request->hasFile('thumbnail')) {
            if ($knowledgePost->thumbnail) {
                Storage::disk('public')->delete($knowledgePost->thumbnail);
            }
            $knowledgePost->thumbnail = $request->file('thumbnail')->store('knowledge-thumbnails', 'public');
        }

        $knowledgePost->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
        ]);

        if ($user->isAdmin()) {
            return redirect()->route('admin.knowledge.index')->with('success', 'Knowledge post updated successfully.');
        }

        return redirect()->route('knowledge.my')->with('success', 'Knowledge post updated successfully.');
    }

    /**
     * Remove the specified post from storage.
     * Restricted to post author verified alumni or Administrators.
     *
     * @param  \App\Models\KnowledgePost  $knowledgePost
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(KnowledgePost $knowledgePost): RedirectResponse
    {
        $user = auth()->user();

        // Admin OR verified Alumni can delete
        if (!($user->isAdmin() || ($user->isAlumni() && $user->isVerified()))) {
            abort(403, 'Unauthorized.');
        }

        // If not Admin, must be post author owner
        if (!$user->isAdmin() && $knowledgePost->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        // Purge thumbnail file from disk if it exists
        if ($knowledgePost->thumbnail) {
            Storage::disk('public')->delete($knowledgePost->thumbnail);
        }

        $knowledgePost->delete();

        if ($user->isAdmin()) {
            return redirect()->route('admin.knowledge.index')->with('success', 'Knowledge post deleted successfully.');
        }

        return redirect()->route('knowledge.my')->with('success', 'Knowledge post deleted successfully.');
    }

    /**
     * Display a listing of knowledge posts written by the logged-in author.
     * Restricted to verified Alumni.
     *
     * @return \Illuminate\View\View
     */
    public function myKnowledge(): View
    {
        $user = auth()->user();

        // Enforce verified alumni role
        if (!($user->isAlumni() && $user->isVerified())) {
            abort(403, 'Unauthorized. Only verified alumni can view their written posts.');
        }

        // Retrieve only own posts, newest first
        $posts = KnowledgePost::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('knowledge.my-knowledge', [
            'posts' => $posts,
        ]);
    }

    /**
     * Display a listing of all knowledge posts for administrators.
     * Restricted to Administrators.
     *
     * @return \Illuminate\View\View
     */
    public function adminIndex(): View
    {
        $user = auth()->user();

        // Enforce admin role
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized. Only administrators can access this page.');
        }

        // Query all posts regardless of status, newest first
        $posts = KnowledgePost::with(['user.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('knowledge.admin-index', [
            'posts' => $posts,
        ]);
    }

    /**
     * Show the edit form populated with post details for administrators.
     * Restricted to Administrators.
     *
     * @param  \App\Models\KnowledgePost  $knowledgePost
     * @return \Illuminate\View\View
     */
    public function adminEdit(KnowledgePost $knowledgePost): View
    {
        $user = auth()->user();

        // Enforce admin role
        if (!$user->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        return view('knowledge.edit', [
            'post' => $knowledgePost,
        ]);
    }
}
