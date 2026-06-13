<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register route middleware aliases for role-based access control (RBAC)
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'student' => \App\Http\Middleware\StudentMiddleware::class,
            'alumni' => \App\Http\Middleware\AlumniMiddleware::class,
        ]);

        // Define login redirection logic based on user roles
        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            $user = $request->user();

            if ($user) {
                if ($user->isAdmin()) {
                    return route('admin.dashboard');
                }
                if ($user->isStudent()) {
                    return route('student.dashboard');
                }
                if ($user->isAlumni()) {
                    if ($user->isVerified()) {
                        return route('alumni.dashboard');
                    }
                    return route('verification.pending');
                }
            }

            return route('dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
