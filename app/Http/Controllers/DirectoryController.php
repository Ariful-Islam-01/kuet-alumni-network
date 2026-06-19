<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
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
     * Display a paginated listing of verified alumni profiles with search and filter capabilities.
     * Eager loads profile relationship to prevent N+1 queries.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Validate request parameters for search and filtering
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string'],
            'batch' => ['nullable', 'string'],
            'graduation_year' => ['nullable', 'integer'],
            'company' => ['nullable', 'string'],
        ]);

        // Dynamically fetch unique departments, batches, and graduation years from verified profiles for filter dropdowns
        $departments = Profile::whereHas('user', function ($q) {
                $q->where('role', User::ROLE_ALUMNI)->where('is_verified', true);
            })
            ->whereNotNull('department')
            ->where('department', '<>', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        $batches = Profile::whereHas('user', function ($q) {
                $q->where('role', User::ROLE_ALUMNI)->where('is_verified', true);
            })
            ->whereNotNull('batch')
            ->where('batch', '<>', '')
            ->distinct()
            ->orderBy('batch')
            ->pluck('batch');

        $graduationYears = Profile::whereHas('user', function ($q) {
                $q->where('role', User::ROLE_ALUMNI)->where('is_verified', true);
            })
            ->whereNotNull('graduation_year')
            ->distinct()
            ->orderByDesc('graduation_year')
            ->pluck('graduation_year');

        // Query builder starting with verified alumni only
        $query = User::where('role', User::ROLE_ALUMNI)
            ->where('is_verified', true)
            ->with('profile');

        $search = $validated['search'] ?? null;
        $department = $validated['department'] ?? null;
        $batch = $validated['batch'] ?? null;
        $graduationYear = $validated['graduation_year'] ?? null;
        $company = $validated['company'] ?? null;

        // Apply advanced search block across User Name and Profile fields
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('profile', function ($pq) use ($search) {
                      $pq->where('department', 'like', "%{$search}%")
                         ->orWhere('batch', 'like', "%{$search}%")
                         ->orWhere('graduation_year', 'like', "%{$search}%")
                         ->orWhere('company', 'like', "%{$search}%")
                         ->orWhere('designation', 'like', "%{$search}%");
                  });
            });
        }

        // Apply filters using conditional query builder when()
        $query->when($department, function ($q) use ($department) {
            $q->whereHas('profile', function ($pq) use ($department) {
                $pq->where('department', $department);
            });
        });

        $query->when($batch, function ($q) use ($batch) {
            $q->whereHas('profile', function ($pq) use ($batch) {
                $pq->where('batch', $batch);
            });
        });

        $query->when($graduationYear, function ($q) use ($graduationYear) {
            $q->whereHas('profile', function ($pq) use ($graduationYear) {
                $pq->where('graduation_year', $graduationYear);
            });
        });

        $query->when($company, function ($q) use ($company) {
            $q->whereHas('profile', function ($pq) use ($company) {
                $pq->where('company', 'like', "%{$company}%");
            });
        });

        // Paginate results (15 per page) and preserve search/filter query parameters
        $alumni = $query->paginate(15)->withQueryString();

        return view('alumni.index', [
            'alumni' => $alumni,
            'departments' => $departments,
            'batches' => $batches,
            'graduationYears' => $graduationYears,
            'inputs' => $validated,
        ]);
    }

    /**
     * Display the public profile of a verified alumni.
     * Enforces privacy and role-based viewing rules.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function show(User $user): View
    {
        // Enforce that target user is an alumni
        if (!$user->isAlumni()) {
            abort(404, 'User is not an alumni.');
        }

        // Authorization check: Students and Alumni may only view verified alumni profiles.
        // Admins may view all alumni profiles (verified or unverified).
        $authUser = auth()->user();
        if (!$authUser->isAdmin() && !$user->isVerified()) {
            abort(403, 'Unauthorized. This profile is pending verification.');
        }

        // Initialize or fetch the profile safely
        $profile = $user->profile()->firstOrCreate([]);

        return view('alumni.show', [
            'alumni' => $user,
            'profile' => $profile,
        ]);
    }
}
