<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Class JobController
 *
 * Handles CRUD management of job/internship board postings.
 * Enforces role permissions: Students can view jobs only,
 * Alumni can perform CRUD operations on their own postings.
 *
 * @package App\Http\Controllers
 */
class JobController extends Controller
{
    /**
     * Display a paginated listing of open jobs (public directory).
     * Visible to all authenticated roles (Students, Alumni, Admins).
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Fetch only jobs with Open status, paginated 15 per page.
        $jobs = Job::where('status', 'Open')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('jobs.index', [
            'jobs' => $jobs,
        ]);
    }

    /**
     * Display details for a specific job posting.
     * Visible to all authenticated roles.
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\View\View
     */
    public function show(Job $job): View
    {
        return view('jobs.show', [
            'job' => $job,
        ]);
    }

    /**
     * Display all job postings created by the authenticated alumni user.
     * Restricted to Alumni.
     *
     * @return \Illuminate\View\View
     */
    public function myJobs(): View
    {
        $user = auth()->user();

        // Enforce that only alumni can manage their job postings
        if (!$user->isAlumni()) {
            abort(403, 'Unauthorized. Only alumni can access this page.');
        }

        // Fetch all jobs belonging to the authenticated alumni
        $jobs = Job::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('jobs.my-jobs', [
            'jobs' => $jobs,
        ]);
    }

    /**
     * Show the form for creating a new job posting.
     * Restricted to Alumni.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        // Enforce that only alumni can create jobs
        if (!auth()->user()->isAlumni()) {
            abort(403, 'Unauthorized. Only alumni can create jobs.');
        }

        return view('jobs.create');
    }

    /**
     * Store a newly created job posting in storage.
     * Restricted to Alumni.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Enforce that only alumni can create jobs
        if (!auth()->user()->isAlumni()) {
            abort(403, 'Unauthorized.');
        }

        // Validate MSD fields only
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'max:255'],
            'job_type' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'application_deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'status' => ['required', 'string', 'in:Open,Closed'],
        ]);

        // Create and associate the job with the authenticated user
        auth()->user()->jobs()->create($validated);

        return redirect()->route('jobs.my-jobs')->with('success', 'Job posting created successfully.');
    }

    /**
     * Show the form for editing an existing job posting.
     * Restricted to the owner alumni.
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\View\View
     */
    public function edit(Job $job): View
    {
        // Enforce that only alumni owner can edit
        if (!auth()->user()->isAlumni() || $job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized to edit this job posting.');
        }

        return view('jobs.edit', [
            'job' => $job,
        ]);
    }

    /**
     * Update the specified job posting in storage.
     * Restricted to the owner alumni.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Job $job): RedirectResponse
    {
        // Enforce that only alumni owner can update
        if (!auth()->user()->isAlumni() || $job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        // Validate MSD fields only
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'max:255'],
            'job_type' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'application_deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'status' => ['required', 'string', 'in:Open,Closed'],
        ]);

        $job->update($validated);

        return redirect()->route('jobs.my-jobs')->with('success', 'Job posting updated successfully.');
    }

    /**
     * Remove the specified job posting from storage.
     * Restricted to the owner alumni.
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Job $job): RedirectResponse
    {
        // Enforce that only alumni owner can delete
        if (!auth()->user()->isAlumni() || $job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        $job->delete();

        return redirect()->route('jobs.my-jobs')->with('success', 'Job posting deleted successfully.');
    }
}
