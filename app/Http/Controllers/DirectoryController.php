<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Class DirectoryController
 *
 * Handles viewing of the verified Alumni Directory.
 * Accessible to all authenticated users (Students, Alumni, and Administrators).
 *
 * @package App\Http\Controllers
 */
class DirectoryController extends Controller
{
    /**
     * Display a paginated listing of verified alumni profiles.
     * Eager loads profile relationship to prevent N+1 queries.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Query verified alumni records and eager load profiles, paginated 15 per page.
        $alumni = User::where('role', User::ROLE_ALUMNI)
            ->where('is_verified', true)
            ->with('profile')
            ->paginate(15);

        return view('alumni.index', [
            'alumni' => $alumni,
        ]);
    }
}
