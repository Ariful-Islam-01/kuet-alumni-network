<?php

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Central dashboard router: directs authenticated users to their role-specific landing path
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Alumni Directory
    Route::get('/alumni', [\App\Http\Controllers\DirectoryController::class, 'index'])->name('alumni.index');
    Route::get('/alumni/{user}', [\App\Http\Controllers\DirectoryController::class, 'show'])
        ->name('alumni.show')
        ->whereNumber('user');

    // Job & Internship Board (Future implementation placeholders)
    Route::get('/jobs', function () { abort(501); })->name('jobs.index');
    Route::get('/jobs/create', function () { abort(501); })->name('jobs.create');
    Route::post('/jobs', function () { abort(501); })->name('jobs.store');
    Route::get('/jobs/{job}', function () { abort(501); })->name('jobs.show');
    Route::get('/jobs/{job}/edit', function () { abort(501); })->name('jobs.edit');
    Route::match(['put', 'patch'], '/jobs/{job}', function () { abort(501); })->name('jobs.update');
    Route::delete('/jobs/{job}', function () { abort(501); })->name('jobs.destroy');
    Route::post('/jobs/{job}/apply', function () { abort(501); })->name('jobs.apply');
    Route::get('/applications', function () { abort(501); })->name('applications.index');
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
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Alumni verification routes
    Route::get('/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verifications.index');
    Route::get('/verifications/{user}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verifications.show');
    Route::post('/verifications/{user}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verifications.approve');
    Route::post('/verifications/{user}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verifications.reject');
});

// Route group reserved for students
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');
});

// Route group reserved for alumni (verified)
Route::middleware(['auth', 'alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'alumni'])->name('dashboard');
});

// Route for unverified alumni pending administrative review
Route::get('/alumni/pending-verification', [DashboardController::class, 'pending'])
    ->middleware(['auth', 'alumni'])
    ->name('verification.pending');
