<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class DashboardController
 *
 * Handles centralized role-based dashboard rendering.
 * Serves dashboard pages directly on /dashboard route depending on user roles.
 *
 * @package App\Http\Controllers
 */
class DashboardController extends Controller
{
    /**
     * CENTRAL ROUTER: Render correct dashboard layout based on role of the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // 1. Admin redirect/render logic
        if ($user->isAdmin()) {
            return view('dashboard.admin');
        }

        // 2. Student rendering logic
        if ($user->isStudent()) {
            return $this->studentDashboard($request);
        }

        // 3. Alumni rendering/verification logic
        if ($user->isAlumni()) {
            if ($user->isVerified()) {
                return view('dashboard.alumni');
            }
            return redirect()->route('verification.pending');
        }

        abort(403);
    }

    /**
     * Display the Student dashboard with statistics, quick actions, and recent activities.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function studentDashboard(Request $request): View
    {
        $user = $request->user();

        // Statistics queries: Count ONLY the student's own records
        $stats = [
            'applied_jobs_count' => $user->jobApplications()->count(),
            'registered_events_count' => $user->eventRegistrations()->count(),
            'mentorship_requests_count' => $user->mentorshipsAsStudent()->count(),
            'my_discussions_count' => $user->discussions()->count(),
            'my_knowledge_posts_count' => $user->knowledgePosts()->count(),
        ];

        // Recent activity queries: Latest 5 records for each type, newest first
        $recentJobApplications = $user->jobApplications()
            ->with(['job'])
            ->latest()
            ->take(5)
            ->get();

        $recentEventRegistrations = $user->eventRegistrations()
            ->with(['event'])
            ->latest()
            ->take(5)
            ->get();

        $recentDiscussions = $user->discussions()
            ->latest()
            ->take(5)
            ->get();

        $recentKnowledgePosts = $user->knowledgePosts()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.student', [
            'stats' => $stats,
            'recentJobApplications' => $recentJobApplications,
            'recentEventRegistrations' => $recentEventRegistrations,
            'recentDiscussions' => $recentDiscussions,
            'recentKnowledgePosts' => $recentKnowledgePosts,
        ]);
    }
}
