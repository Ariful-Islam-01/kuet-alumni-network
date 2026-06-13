<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class DashboardController
 *
 * Handles routing and placeholders for Student and Alumni dashboards
 * as well as the pending verification landing page.
 *
 * @package App\Http\Controllers
 */
class DashboardController extends Controller
{
    /**
     * Redirect authenticated users to their role-specific dashboard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Admin redirect logic
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Student redirect logic
        if ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        // Alumni redirect logic (incorporating verification status checks)
        if ($user->isAlumni()) {
            if ($user->isVerified()) {
                return redirect()->route('alumni.dashboard');
            }
            return redirect()->route('verification.pending');
        }

        // Fallback redirection
        return redirect('/');
    }

    /**
     * Display the Student dashboard placeholder page.
     *
     * @return \Illuminate\View\View
     */
    public function student(): View
    {
        return view('dashboard.student');
    }

    /**
     * Display the Alumni dashboard placeholder page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function alumni(Request $request)
    {
        // Enforce verification status on alumni dashboard access
        if (! $request->user()->isVerified()) {
            return redirect()->route('verification.pending');
        }

        return view('dashboard.alumni');
    }

    /**
     * Display the pending verification page for unverified alumni.
     *
     * @return \Illuminate\View\View
     */
    public function pending(): View
    {
        return view('auth.pending-verification');
    }
}
