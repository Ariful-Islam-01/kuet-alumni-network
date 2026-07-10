<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobResource;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class JobApiController
 *
 * Exposes read-only API endpoints for job postings.
 *
 * @package App\Http\Controllers\Api
 */
class JobApiController extends Controller
{
    /**
     * Display a listing of open jobs.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $jobs = Job::where('status', 'open')
            ->with('user')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Job postings retrieved successfully.',
            'data' => JobResource::collection($jobs),
        ]);
    }

    /**
     * Display the specified job details.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $job = Job::with('user')->find($id);

        if (! $job) {
            return response()->json([
                'success' => false,
                'message' => 'Job posting not found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Job details retrieved successfully.',
            'data' => new JobResource($job),
        ]);
    }
}
