<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

/**
 * Class JobApplicationController
 *
 * Handles student job application submissions and tracking.
 * Enforces role permissions: Students can apply and view their applications.
 *
 * @package App\Http\Controllers
 */
class JobApplicationController extends Controller
{
    /**
     * Show the application form for a specific job posting.
     * Restricted to Student role.
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\View\View
     */
    public function apply(Job $job): View
    {
        // Enforce that only students can apply for jobs
        if (!auth()->user()->isStudent()) {
            abort(403, 'Unauthorized. Only students can apply for jobs.');
        }

        // Prevent duplicate applications
        $alreadyApplied = JobApplication::where('job_id', $job->id)
            ->where('student_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            abort(400, 'You have already applied for this job.');
        }

        return view('jobs.apply', [
            'job' => $job,
        ]);
    }

    /**
     * Store a job application in the database.
     * Restricted to Student role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Job $job): RedirectResponse
    {
        // Enforce that only students can submit applications
        if (!auth()->user()->isStudent()) {
            abort(403, 'Unauthorized.');
        }

        // Prevent duplicate applications
        $alreadyApplied = JobApplication::where('job_id', $job->id)
            ->where('student_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return redirect()->route('jobs.show', $job)->withErrors(['error' => 'You have already applied for this job.']);
        }

        // Validate cover letter (required textarea) and resume (PDF only, maximum 2 MB)
        $validated = $request->validate([
            'cover_letter' => ['required', 'string'],
            'resume' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        $resumePath = null;

        // Comment upload logic: Stores resume files inside 'storage/app/public/resumes' and stores only the relative path
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $resumePath = $file->store('resumes', 'public');
        }

        // Create the application record
        JobApplication::create([
            'job_id' => $job->id,
            'student_id' => auth()->id(),
            'cover_letter' => $validated['cover_letter'],
            'resume_path' => $resumePath,
            'status' => 'applied', // Default status matching database definition
        ]);

        return redirect()->route('applications.my')->with('success', 'Your application has been submitted successfully.');
    }

    /**
     * Display a listing of applications submitted by the authenticated student.
     * Restricted to Student role.
     *
     * @return \Illuminate\View\View
     */
    public function myApplications(): View
    {
        // Enforce that only students can access their applications list
        if (!auth()->user()->isStudent()) {
            abort(403, 'Unauthorized. Only students can view their applications.');
        }

        // Fetch applications submitted by the current student with associated job information
        $applications = JobApplication::where('student_id', auth()->id())
            ->with('job')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('applications.my-applications', [
            'applications' => $applications,
        ]);
    }
}
