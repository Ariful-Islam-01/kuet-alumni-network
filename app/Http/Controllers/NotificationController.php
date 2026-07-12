<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class NotificationController
 *
 * Manages custom system notifications for the authenticated user.
 *
 * @package App\Http\Controllers
 */
class NotificationController extends Controller
{
    /**
     * Display a listing of the user's notifications.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Retrieve notifications for the current authenticated user, sorted by created_at desc.
        $notifications = $request->user()->notifications()->latest()->get();

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark a single notification as read.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Notification  $notification
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAsRead(Request $request, Notification $notification): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        // Authorization check: Make sure the notification belongs to the logged-in user.
        if ($notification->user_id !== $request->user()->id) {
            abort(403);
        }

        // Set status to read and persist.
        $notification->update(['is_read' => true]);

        if ($request->expectsJson()) {
            $unreadCount = $request->user()->notifications()->where('is_read', false)->count();
            return response()->json([
                'success' => true,
                'message' => __('Notification marked as read.'),
                'unread_count' => $unreadCount,
            ]);
        }

        return redirect()->back()->with('success', __('Notification marked as read.'));
    }

    /**
     * Mark all unread notifications of the user as read.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function markAllAsRead(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        // Mass update all unread notifications belonging to the logged-in user.
        $request->user()->notifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('All notifications marked as read.'),
                'unread_count' => 0,
            ]);
        }

        return redirect()->back()->with('success', __('All notifications marked as read.'));
    }
}
