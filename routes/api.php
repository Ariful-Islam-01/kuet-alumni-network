<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileApiController;
use App\Http\Controllers\Api\AlumniApiController;
use App\Http\Controllers\Api\JobApiController;
use App\Http\Controllers\Api\EventApiController;
use App\Http\Controllers\Api\KnowledgePostApiController;
use App\Http\Controllers\Api\DiscussionApiController;
use App\Http\Controllers\Api\NotificationApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| These routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group.
|
*/

// Public API routes
Route::post('/login', [AuthController::class, 'login']);
Route::get('/discussions', [DiscussionApiController::class, 'index']);
Route::get('/discussions/{id}', [DiscussionApiController::class, 'show'])->whereNumber('id');

// Authenticated API routes protected by Sanctum token middleware
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Core Module Read-Only REST APIs
    Route::get('/profile', [ProfileApiController::class, 'show']);
    
    Route::get('/alumni', [AlumniApiController::class, 'index']);
    Route::get('/alumni/{id}', [AlumniApiController::class, 'show'])->whereNumber('id');

    Route::get('/jobs', [JobApiController::class, 'index']);
    Route::get('/jobs/{id}', [JobApiController::class, 'show'])->whereNumber('id');

    Route::get('/events', [EventApiController::class, 'index']);
    Route::get('/events/{id}', [EventApiController::class, 'show'])->whereNumber('id');

    Route::get('/knowledge', [KnowledgePostApiController::class, 'index']);
    Route::get('/knowledge/{id}', [KnowledgePostApiController::class, 'show'])->whereNumber('id');

    Route::get('/notifications', [NotificationApiController::class, 'index']);
});
