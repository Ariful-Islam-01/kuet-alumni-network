<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Job;
use App\Models\Event;
use App\Models\Mentorship;
use App\Models\KnowledgePost;

/**
 * Class AdminController
 *
 * Handles the administrator home page and control panel index.
 * Only accessible by users with the admin role.
 *
 * @package App\Http\Controllers
 */
class AdminController extends Controller
{
    /**
     * Display the Admin Control Panel Home page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // 1. Quick Statistics: Counts database states
        $stats = [
            'pending_alumni_count' => User::where('role', User::ROLE_ALUMNI)
                ->where('is_verified', false)
                ->count(),
            'open_jobs_count' => Job::where('status', 'open')->count(),
            'upcoming_events_count' => Event::where('status', 'Upcoming')->count(),
            'unread_notifications_count' => $user->notifications()->where('is_read', false)->count(),
        ];

        // 2. Pending Items: Latest 5 records, eager-loaded to avoid N+1 queries
        $pendingVerifications = User::where('role', User::ROLE_ALUMNI)
            ->where('is_verified', false)
            ->with(['profile'])
            ->latest()
            ->take(5)
            ->get();

        $pendingMentorships = Mentorship::where('status', 'pending')
            ->with(['student', 'mentor'])
            ->latest()
            ->take(5)
            ->get();

        $upcomingEvents = Event::where('status', 'Upcoming')
            ->with(['user'])
            ->latest()
            ->take(5)
            ->get();

        // 3. Recent Activities: Latest 5 records, eager-loaded to avoid N+1 queries
        $newestUsers = User::latest()->take(5)->get();
        
        $newestJobs = Job::with(['user'])
            ->latest()
            ->take(5)
            ->get();

        $newestEvents = Event::with(['user'])
            ->latest()
            ->take(5)
            ->get();

        $newestKnowledgePosts = KnowledgePost::with(['user'])
            ->latest()
            ->take(5)
            ->get();

        // Renders the admin index control panel view with stats, pending lists, and activities
        return view('admin.index', [
            'stats' => $stats,
            'pendingVerifications' => $pendingVerifications,
            'pendingMentorships' => $pendingMentorships,
            'upcomingEvents' => $upcomingEvents,
            'newestUsers' => $newestUsers,
            'newestJobs' => $newestJobs,
            'newestEvents' => $newestEvents,
            'newestKnowledgePosts' => $newestKnowledgePosts,
        ]);
    }
}
