<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\GoalResource;
use App\Models\Goal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * Display a listing of goals
     */
    public function index(Request $request): JsonResponse
    {
        $goals = Goal::where('user_id', $request->user()->id)
            ->with('account')
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => GoalResource::collection($goals),
        ]);
    }

    /**
     * Get goal progress
     */
    public function progress(Goal $goal): JsonResponse
    {
        $this->authorize('view', $goal);

        $progress = ($goal->current_amount / $goal->target_amount) * 100;

        return response()->json([
            'goal' => new GoalResource($goal),
            'progress_percentage' => round($progress, 2),
            'remaining_amount' => $goal->target_amount - $goal->current_amount,
        ]);
    }
}






