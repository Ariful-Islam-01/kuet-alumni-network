<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\MentorshipController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\KnowledgePostController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\DiscussionReplyController;
use App\Http\Controllers\AdminDiscussionReplyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Central dashboard router: directs authenticated users to their role-specific landing path
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Public Discussions Listing & Details
Route::get('/discussions', [DiscussionController::class, 'index'])->name('discussions.index');
Route::get('/discussions/{discussion}', [DiscussionController::class, 'show'])->name('discussions.show')->whereNumber('discussion');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Alumni Directory
    Route::get('/alumni', [\App\Http\Controllers\DirectoryController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/{user}', [\App\Http\Controllers\DirectoryController::class, 'show'])
        ->name('alumni.show')
        ->whereNumber('user');

    // Job & Internship Board
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/my-jobs', [JobController::class, 'myJobs'])->name('jobs.my-jobs');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show')->whereNumber('job');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit')->whereNumber('job');
    Route::match(['put', 'patch'], '/jobs/{job}', [JobController::class, 'update'])->name('jobs.update')->whereNumber('job');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy')->whereNumber('job');
    Route::get('/jobs/{job}/apply', [JobApplicationController::class, 'apply'])->name('jobs.apply')->whereNumber('job');
    Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply.store')->whereNumber('job');
    Route::get('/my-applications', [JobApplicationController::class, 'myApplications'])->name('applications.my');
    Route::get('/jobs/{job}/applicants', [JobApplicationController::class, 'applicants'])->name('jobs.applicants')->whereNumber('job');
    Route::patch('/applications/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('applications.status.update')->whereNumber('application');
    Route::get('/applications/{application}/resume', [JobApplicationController::class, 'downloadResume'])->name('applications.resume.download')->whereNumber('application');

    // Mentorship Program (Future implementation placeholders)
    Route::get('/mentorships', function () { abort(501); })->name('mentorships.index');
    Route::get('/mentorship/request/{mentor}', [MentorshipController::class, 'create'])->name('mentorships.create')->whereNumber('mentor');
    Route::post('/mentorship/request/{mentor}', [MentorshipController::class, 'store'])->name('mentorships.store')->whereNumber('mentor');
    Route::get('/my-mentorships', [MentorshipController::class, 'myRequests'])->name('mentorships.my');
    Route::get('/mentor/requests', [MentorshipController::class, 'incomingRequests'])->name('mentorships.incoming');
    Route::get('/mentor/mentees', [MentorshipController::class, 'activeMentees'])->name('mentorships.mentees');
    Route::patch('/mentorship/{mentorship}/status', [MentorshipController::class, 'updateStatus'])->name('mentorships.status.update')->whereNumber('mentorship');

    // Event Management & Registration (Future implementation placeholders)
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show')->whereNumber('event');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit')->whereNumber('event');
    Route::match(['put', 'patch'], '/events/{event}', [EventController::class, 'update'])->name('events.update')->whereNumber('event');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy')->whereNumber('event');
    Route::post('/events/{event}/register', [EventRegistrationController::class, 'store'])->name('events.register')->whereNumber('event');
    Route::delete('/events/{event}/unregister', function () { abort(501); })->name('events.unregister')->whereNumber('event');
    Route::get('/my-events', [EventController::class, 'myEvents'])->name('events.my');
    Route::get('/my-event-registrations', [EventRegistrationController::class, 'myRegistrations'])->name('registrations.my');
    Route::get('/events/{event}/participants', [EventController::class, 'participants'])->name('events.participants')->whereNumber('event');
    Route::get('/events/managed', function () { abort(501); })->name('events.managed');
    Route::get('/events/{event}/attendees', function () { abort(501); })->name('events.attendees')->whereNumber('event');

    // Knowledge Hub
    Route::get('/knowledge', [KnowledgePostController::class, 'index'])->name('knowledge.index');
    Route::get('/knowledge/create', [KnowledgePostController::class, 'create'])->name('knowledge.create');
    Route::post('/knowledge', [KnowledgePostController::class, 'store'])->name('knowledge.store');
    Route::get('/knowledge/{knowledgePost}', [KnowledgePostController::class, 'show'])->name('knowledge.show')->whereNumber('knowledgePost');
    Route::get('/knowledge/{knowledgePost}/edit', [KnowledgePostController::class, 'edit'])->name('knowledge.edit')->whereNumber('knowledgePost');
    Route::match(['put', 'patch'], '/knowledge/{knowledgePost}', [KnowledgePostController::class, 'update'])->name('knowledge.update')->whereNumber('knowledgePost');
    Route::delete('/knowledge/{knowledgePost}', [KnowledgePostController::class, 'destroy'])->name('knowledge.destroy')->whereNumber('knowledgePost');
    Route::get('/my-knowledge', [KnowledgePostController::class, 'myKnowledge'])->name('knowledge.my');

    // Community Discussions
    Route::get('/discussions/create', [DiscussionController::class, 'create'])->name('discussions.create');
    Route::post('/discussions', [DiscussionController::class, 'store'])->name('discussions.store');
    Route::get('/discussions/{discussion}/edit', [DiscussionController::class, 'edit'])->name('discussions.edit')->whereNumber('discussion');
    Route::match(['put', 'patch'], '/discussions/{discussion}', [DiscussionController::class, 'update'])->name('discussions.update')->whereNumber('discussion');
    Route::delete('/discussions/{discussion}', [DiscussionController::class, 'destroy'])->name('discussions.destroy')->whereNumber('discussion');
    Route::get('/my-discussions', [DiscussionController::class, 'myDiscussions'])->name('discussions.my');

    // Discussion Replies
    Route::post('/discussions/{discussion}/replies', [DiscussionReplyController::class, 'store'])->name('replies.store')->whereNumber('discussion');
    Route::get('/discussion-replies/{reply}/edit', [DiscussionReplyController::class, 'edit'])->name('replies.edit')->whereNumber('reply');
    Route::match(['put', 'patch'], '/discussion-replies/{reply}', [DiscussionReplyController::class, 'update'])->name('replies.update')->whereNumber('reply');
    Route::delete('/discussion-replies/{reply}', [DiscussionReplyController::class, 'destroy'])->name('replies.destroy')->whereNumber('reply');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read')->whereNumber('notification');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Role-Protected Routes
|--------------------------------------------------------------------------
|
| The following route groups are configured to protect routes based on the
| authenticated user's role (admin, student, or alumni).
|
*/

// Route group reserved for administrators
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('home');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Alumni verification routes
    Route::get('/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verifications.index');
    Route::get('/verifications/{user}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verifications.show');
    Route::post('/verifications/{user}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verifications.approve');
    Route::post('/verifications/{user}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verifications.reject');

    // Admin Knowledge Management
    Route::get('/knowledge', [KnowledgePostController::class, 'adminIndex'])->name('knowledge.index');
    Route::get('/knowledge/{knowledgePost}/edit', [KnowledgePostController::class, 'adminEdit'])->name('knowledge.edit')->whereNumber('knowledgePost');

    // Admin Discussions & Replies Management
    Route::get('/discussions', [DiscussionController::class, 'adminIndex'])->name('discussions.index');
    Route::get('/discussions/{discussion}/edit', [DiscussionController::class, 'adminEdit'])->name('discussions.edit')->whereNumber('discussion');
    Route::patch('/discussions/{discussion}/status', [DiscussionController::class, 'updateStatus'])->name('discussions.status')->whereNumber('discussion');
    Route::get('/replies', [AdminDiscussionReplyController::class, 'index'])->name('replies.index');
    Route::delete('/replies/{reply}', [AdminDiscussionReplyController::class, 'destroy'])->name('replies.destroy')->whereNumber('reply');
});

// Route for unverified alumni pending administrative review
Route::view('/alumni/pending-verification', 'auth.pending-verification')
    ->middleware(['auth', 'alumni'])
    ->name('verification.pending');
