<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AlumniResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class AlumniApiController
 *
 * Exposes read-only API endpoints for browsing the alumni directory.
 *
 * @package App\Http\Controllers\Api
 */
class AlumniApiController extends Controller
{
    /**
     * Display a listing of alumni users.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $alumni = User::where('role', User::ROLE_ALUMNI)
            ->where('status', User::STATUS_ACTIVE)
            ->with('profile')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Alumni directory retrieved successfully.',
            'data' => AlumniResource::collection($alumni),
        ]);
    }

    /**
     * Display the specified alumni details.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $alumnus = User::where('role', User::ROLE_ALUMNI)
            ->with('profile')
            ->find($id);

        if (! $alumnus) {
            return response()->json([
                'success' => false,
                'message' => 'Alumni record not found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Alumni details retrieved successfully.',
            'data' => new AlumniResource($alumnus),
        ]);
    }
}
