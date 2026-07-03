<?php

namespace App\Http\Controllers;

use App\Models\DiscussionReply;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class AdminDiscussionReplyController
 *
 * Handles moderation/listing and deletion of discussion replies by site administrators.
 *
 * @package App\Http\Controllers
 */
class AdminDiscussionReplyController extends Controller
{
    /**
     * Display a listing of all replies for moderation.
     * Restricted to administrators.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        // Fetch all replies sorted by newest first
        $replies = DiscussionReply::with(['discussion', 'user.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('discussions.admin-replies', [
            'replies' => $replies,
        ]);
    }

    /**
     * Delete the specified reply from database.
     * Restricted to administrators.
     *
     * @param  \App\Models\DiscussionReply  $reply
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(DiscussionReply $reply): RedirectResponse
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $reply->delete();

        return redirect()->route('admin.replies.index')->with('success', 'Reply deleted successfully by Administrator.');
    }
}
