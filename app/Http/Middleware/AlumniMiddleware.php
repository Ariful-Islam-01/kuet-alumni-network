<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class AlumniMiddleware
 *
 * Ensures that the authenticated user possesses the 'alumni' role.
 * If not authenticated, or if the role does not match, a 403 Forbidden is returned.
 *
 * @package App\Http\Middleware
 */
class AlumniMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Checks if the authenticated user has the alumni role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verify that the user is authenticated and is an alumni
        if ($request->user() && $request->user()->isAlumni()) {
            return $next($request);
        }

        // Return 403 Forbidden if check fails
        abort(403, 'Unauthorized access - Alumni role required.');
    }
}
