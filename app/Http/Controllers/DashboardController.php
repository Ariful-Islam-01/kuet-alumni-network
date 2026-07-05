<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\KnowledgePost;
use App\Models\Discussion;
use App\Models\Mentorship;
use App\Models\Profile;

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
            return $this->adminDashboard($request);
        }

        // 2. Student rendering logic
        if ($user->isStudent()) {
            return $this->studentDashboard($request);
        }

        // 3. Alumni rendering/verification logic
        if ($user->isAlumni()) {
            if ($user->isVerified()) {
                return $this->alumniDashboard($request);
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

    /**
     * Display the Verified Alumni dashboard with statistics, quick actions, and recent activities.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function alumniDashboard(Request $request): View
    {
        $user = $request->user();

        // Statistics queries: Count ONLY the authenticated user's records
        $stats = [
            'my_job_posts_count' => $user->jobs()->count(),
            'my_knowledge_posts_count' => $user->knowledgePosts()->count(),
            'my_created_events_count' => $user->events()->count(),
            'mentorship_requests_received_count' => $user->mentorshipsAsMentor()->count(),
            'my_discussions_count' => $user->discussions()->count(),
        ];

        // Recent activity queries: Latest 5 records for each type, newest first
        $recentJobs = $user->jobs()
            ->latest()
            ->take(5)
            ->get();

        $recentKnowledgePosts = $user->knowledgePosts()
            ->latest()
            ->take(5)
            ->get();

        $recentEvents = $user->events()
            ->latest()
            ->take(5)
            ->get();

        $recentDiscussions = $user->discussions()
            ->latest()
            ->take(5)
            ->get();

        $recentMentorshipRequests = $user->mentorshipsAsMentor()
            ->with(['student'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.alumni', [
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'recentKnowledgePosts' => $recentKnowledgePosts,
            'recentEvents' => $recentEvents,
            'recentDiscussions' => $recentDiscussions,
            'recentMentorshipRequests' => $recentMentorshipRequests,
        ]);
    }

    /**
     * Display the Admin dashboard with KPI metrics, Chart.js datasets, and recent activities.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function adminDashboard(Request $request): View
    {
        // 1. KPI Statistics queries: Count elements in the database
        $kpis = [
            'total_users_count' => User::count(),
            'students_count' => User::where('role', User::ROLE_STUDENT)->count(),
            'verified_alumni_count' => User::where('role', User::ROLE_ALUMNI)->where('is_verified', true)->count(),
            'jobs_count' => Job::count(),
            'job_applications_count' => JobApplication::count(),
            'events_count' => Event::count(),
            'event_registrations_count' => EventRegistration::count(),
            'knowledge_posts_count' => KnowledgePost::count(),
            'discussions_count' => Discussion::count(),
            'mentorship_requests_count' => Mentorship::count(),
        ];

        // 2. Chart Queries: Group statistics to draw Chart.js visualizations
        
        // Alumni by Department (Bar)
        $alumniByDept = Profile::whereHas('user', function ($query) {
                $query->where('role', User::ROLE_ALUMNI)->where('is_verified', true);
            })
            ->select('department', DB::raw('count(*) as count'))
            ->groupBy('department')
            ->get();

        $alumniByDeptChart = [
            'labels' => $alumniByDept->pluck('department')->map(fn($d) => $d ?: 'Not Specified')->toArray(),
            'counts' => $alumniByDept->pluck('count')->toArray(),
        ];

        // Alumni by Graduation Batch (Bar)
        $alumniByBatch = Profile::whereHas('user', function ($query) {
                $query->where('role', User::ROLE_ALUMNI)->where('is_verified', true);
            })
            ->select('batch', DB::raw('count(*) as count'))
            ->groupBy('batch')
            ->get();

        $alumniByBatchChart = [
            'labels' => $alumniByBatch->pluck('batch')->map(fn($b) => $b ?: 'Not Specified')->toArray(),
            'counts' => $alumniByBatch->pluck('count')->toArray(),
        ];

        // Jobs by Status (Pie)
        $jobsByStatus = Job::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $jobsByStatusChart = [
            'labels' => $jobsByStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray(),
            'counts' => $jobsByStatus->pluck('count')->toArray(),
        ];

        // Events Overview (Pie)
        $eventsOverview = Event::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $eventsOverviewChart = [
            'labels' => $eventsOverview->pluck('status')->map(fn($s) => ucfirst($s))->toArray(),
            'counts' => $eventsOverview->pluck('count')->toArray(),
        ];

        // Knowledge Posts by Category (Pie)
        $knowledgeByCat = KnowledgePost::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();

        $knowledgeByCatChart = [
            'labels' => $knowledgeByCat->pluck('category')->map(fn($c) => ucfirst($c))->toArray(),
            'counts' => $knowledgeByCat->pluck('count')->toArray(),
        ];

        // Mentorship Requests by Status (Pie)
        $mentorshipByStatus = Mentorship::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $mentorshipByStatusChart = [
            'labels' => $mentorshipByStatus->pluck('status')->map(fn($s) => ucfirst($s))->toArray(),
            'counts' => $mentorshipByStatus->pluck('count')->toArray(),
        ];

        // 3. Recent Activity queries: Latest 5 records for each category, newest first (Avoid N+1 queries by eager loading 'user')
        $newestUsers = User::latest()->take(5)->get();
        $newestJobs = Job::with(['user'])->latest()->take(5)->get();
        $newestEvents = Event::with(['user'])->latest()->take(5)->get();
        $newestDiscussions = Discussion::with(['user'])->latest()->take(5)->get();
        $newestKnowledgePosts = KnowledgePost::with(['user'])->latest()->take(5)->get();

        return view('dashboard.admin', [
            'kpis' => $kpis,
            'alumniByDeptChart' => $alumniByDeptChart,
            'alumniByBatchChart' => $alumniByBatchChart,
            'jobsByStatusChart' => $jobsByStatusChart,
            'eventsOverviewChart' => $eventsOverviewChart,
            'knowledgeByCatChart' => $knowledgeByCatChart,
            'mentorshipByStatusChart' => $mentorshipByStatusChart,
            'newestUsers' => $newestUsers,
            'newestJobs' => $newestJobs,
            'newestEvents' => $newestEvents,
            'newestDiscussions' => $newestDiscussions,
            'newestKnowledgePosts' => $newestKnowledgePosts,
        ]);
    }
}
