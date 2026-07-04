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
            return view('dashboard.student');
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
}
