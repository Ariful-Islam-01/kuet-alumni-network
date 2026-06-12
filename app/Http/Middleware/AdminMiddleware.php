<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class AdminMiddleware
 *
 * Ensures that the authenticated user possesses the 'admin' role.
 * If not authenticated, or if the role does not match, a 403 Forbidden is returned.
 *
 * @package App\Http\Middleware
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Checks if the authenticated user has the admin role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verify that the user is authenticated and is an admin
        if ($request->user() && $request->user()->isAdmin()) {
            return $next($request);
        }

        // Return 403 Forbidden if check fails
        abort(403, 'Unauthorized access - Admin role required.');
    }
}
