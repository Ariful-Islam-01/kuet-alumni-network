<?php

namespace App\Http\Controllers;

use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class DiscussionReplyController
 *
 * Handles creation, validation, updating, and deletion of replies inside discussion threads.
 * Restricts reply submission to Open threads.
 *
 * @package App\Http\Controllers
 */
class DiscussionReplyController extends Controller
{
    /**
     * Store a newly created reply in database.
     * Restricted to authenticated users and Open discussions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Discussion  $discussion
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Discussion $discussion): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        // Enforce discussion status is Open
        if ($discussion->status !== 'Open') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. This discussion is closed and does not accept replies.',
                ], 403);
            }
            abort(403, 'Unauthorized. This discussion is closed and does not accept replies.');
        }

        // Validate reply form
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $reply = DiscussionReply::create([
            'discussion_id' => $discussion->id,
            'user_id' => auth()->id(),
            'content' => $validated['content'],
        ]);

        // Send notification to discussion owner (if they are not the reply author)
        if ($discussion->user_id && $discussion->user_id !== auth()->id()) {
            \App\Models\Notification::send(
                $discussion->user_id,
                __('New Discussion Reply'),
                __(':name replied to your topic: :title.', ['name' => auth()->user()->name, 'title' => $discussion->title]),
                'info',
                DiscussionReply::class,
                $reply->id
            );
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('Reply posted successfully.'),
                'data' => [
                    'id' => $reply->id,
                    'content' => $reply->content,
                    'author_name' => auth()->user()->name,
                    'created_at' => $reply->created_at->diffForHumans(),
                ],
            ], 201);
        }

        return redirect()->route('discussions.show', $discussion)->with('success', 'Reply posted successfully.');
    }

    /**
     * Show the form for editing the specified reply.
     * Restricted to reply author.
     *
     * @param  \App\Models\DiscussionReply  $reply
     * @return \Illuminate\View\View
     */
    public function edit(DiscussionReply $reply): View
    {
        // Enforce reply ownership
        if ($reply->user_id !== auth()->id()) {
            abort(403, 'Unauthorized. You cannot edit another user\'s reply.');
        }

        return view('discussions.replies.edit', [
            'reply' => $reply,
        ]);
    }

    /**
     * Update the specified reply in database.
     * Restricted to reply author.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DiscussionReply  $reply
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, DiscussionReply $reply): RedirectResponse
    {
        // Enforce reply ownership
        if ($reply->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        // Validate content
        $validated = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $reply->update([
            'content' => $validated['content'],
        ]);

        return redirect()->route('discussions.show', $reply->discussion_id)->with('success', 'Reply updated successfully.');
    }

    /**
     * Remove the specified reply from database.
     * Restricted to reply author.
     *
     * @param  \App\Models\DiscussionReply  $reply
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(DiscussionReply $reply): RedirectResponse
    {
        // Enforce reply ownership
        if ($reply->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        $discussionId = $reply->discussion_id;
        $reply->delete();

        return redirect()->route('discussions.show', $discussionId)->with('success', 'Reply deleted successfully.');
    }
}
