<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class ProfileApiController
 *
 * Exposes read-only API endpoints for authenticated user profile retrieval.
 *
 * @package App\Http\Controllers\Api
 */
class ProfileApiController extends Controller
{
    /**
     * Display the authenticated user profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->load('profile');

        return response()->json([
            'success' => true,
            'message' => 'User profile retrieved successfully.',
            'data' => [
                'user' => new ProfileResource($user),
            ],
        ]);
    }
}
