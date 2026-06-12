<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Role-Protected Route Scaffolding
|--------------------------------------------------------------------------
|
| The following route groups are configured to protect routes based on the
| authenticated user's role (admin, student, or alumni).
|
*/

// Route group reserved for administrators
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Placeholder for admin dashboard and resource routes
});

// Route group reserved for students
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    // Placeholder for student dashboard and resource routes
});

// Route group reserved for alumni
Route::middleware(['auth', 'alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    // Placeholder for alumni dashboard and resource routes
});
