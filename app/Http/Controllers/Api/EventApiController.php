<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class EventApiController
 *
 * Exposes read-only API endpoints for event management.
 *
 * @package App\Http\Controllers\Api
 */
class EventApiController extends Controller
{
    /**
     * Display a listing of upcoming/active events.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $events = Event::with('user')
            ->latest('event_date')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Events list retrieved successfully.',
            'data' => EventResource::collection($events),
        ]);
    }

    /**
     * Display the specified event details.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $event = Event::with('user')->find($id);

        if (! $event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event details retrieved successfully.',
            'data' => new EventResource($event),
        ]);
    }
}
