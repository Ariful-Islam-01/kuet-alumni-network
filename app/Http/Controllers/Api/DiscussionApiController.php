<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DiscussionResource;
use App\Models\Discussion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class DiscussionApiController
 *
 * Exposes read-only API endpoints for Community Discussions threads.
 *
 * @package App\Http\Controllers\Api
 */
class DiscussionApiController extends Controller
{
    /**
     * Display a listing of community discussions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $discussions = Discussion::with('user')
            ->withCount('replies')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Discussions retrieved successfully.',
            'data' => DiscussionResource::collection($discussions),
        ]);
    }

    /**
     * Display the specified discussion thread and its replies.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $discussion = Discussion::with(['user', 'replies.user'])->find($id);

        if (! $discussion) {
            return response()->json([
                'success' => false,
                'message' => 'Discussion thread not found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Discussion details retrieved successfully.',
            'data' => new DiscussionResource($discussion),
        ]);
    }
}
