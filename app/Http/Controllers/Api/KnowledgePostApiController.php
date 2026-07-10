<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\KnowledgePostResource;
use App\Models\KnowledgePost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class KnowledgePostApiController
 *
 * Exposes read-only API endpoints for Knowledge Hub published articles.
 *
 * @package App\Http\Controllers\Api
 */
class KnowledgePostApiController extends Controller
{
    /**
     * Display a listing of published knowledge hub articles.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $posts = KnowledgePost::where('status', 'Published')
            ->with('user')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Knowledge posts retrieved successfully.',
            'data' => KnowledgePostResource::collection($posts),
        ]);
    }

    /**
     * Display the specified knowledge hub article.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $post = KnowledgePost::where('status', 'Published')
            ->with('user')
            ->find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Knowledge post not found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Knowledge post retrieved successfully.',
            'data' => new KnowledgePostResource($post),
        ]);
    }
}
