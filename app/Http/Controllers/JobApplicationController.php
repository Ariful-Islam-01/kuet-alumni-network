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
        $application = JobApplication::create([
            'job_id' => $job->id,
            'student_id' => auth()->id(),
            'cover_letter' => $validated['cover_letter'],
            'resume_path' => $resumePath,
            'status' => 'applied', // Default status matching database definition
        ]);

        // Send notification to applicant (student)
        \App\Models\Notification::send(
            auth()->id(),
            __('Application Submitted'),
            __('You have successfully applied for the job: :title at :company.', ['title' => $job->title, 'company' => $job->company]),
            'info',
            JobApplication::class,
            $application->id
        );

        // Send notification to job owner (alumni)
        if ($job->user_id) {
            \App\Models\Notification::send(
                $job->user_id,
                __('New Job Application'),
                __(':name has applied for your job post: :title.', ['name' => auth()->user()->name, 'title' => $job->title]),
                'info',
                JobApplication::class,
                $application->id
            );
        }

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

    /**
     * Display the list of applicants for a specific job posting.
     * Restricted to the owner alumni.
     *
     * @param  \App\Models\Job  $job
     * @return \Illuminate\View\View
     */
    public function applicants(Job $job): View
    {
        // Enforce role permission: Only alumni who posted the job can view the applicants.
        if (!auth()->user()->isAlumni() || $job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized. You can only view applicants for your own job postings.');
        }

        // Fetch applications with eager loaded student and profile details to avoid N+1 queries.
        $applications = JobApplication::where('job_id', $job->id)
            ->with(['student.profile'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('jobs.applicants', [
            'job' => $job,
            'applications' => $applications,
        ]);
    }

    /**
     * Update status for a specific job application.
     * Restricted to the owner alumni.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\JobApplication  $application
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, JobApplication $application): RedirectResponse
    {
        // Enforce role permission: Only the alumni owner of the job can update status.
        if (!auth()->user()->isAlumni() || $application->job->user_id !== auth()->id()) {
            abort(403, 'Unauthorized.');
        }

        // Validate that status can only be updated to Pending, Shortlisted, or Rejected
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Shortlisted,Rejected'],
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success', 'Applicant status updated successfully.');
    }

    /**
     * Download a student's resume securely using Laravel Storage.
     * Restricted to the student applicant or the alumni owner of the job.
     *
     * @param  \App\Models\JobApplication  $application
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function downloadResume(JobApplication $application)
    {
        $user = auth()->user();

        // Enforce role permission: Only the alumni owner of the job OR the student applicant can download the resume.
        $isOwner = ($user->isAlumni() && $application->job->user_id === $user->id);
        $isApplicant = ($user->isStudent() && $application->student_id === $user->id);

        if (!$isOwner && !$isApplicant) {
            abort(403, 'Unauthorized to download this resume.');
        }

        // Verify that the resume path exists and the file is present in Laravel public disk storage
        if (!$application->resume_path || !Storage::disk('public')->exists($application->resume_path)) {
            abort(404, 'Resume file not found on the server.');
        }

        return Storage::disk('public')->download($application->resume_path);
    }
}
