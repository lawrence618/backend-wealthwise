<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BudgetResource;
use App\Models\Budget;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * Display a listing of budgets
     */
    public function index(Request $request): JsonResponse
    {
        $budgets = Budget::where('user_id', $request->user()->id)
            ->with('account')
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => BudgetResource::collection($budgets),
        ]);
    }

    /**
     * Get budget progress
     */
    public function progress(Budget $budget): JsonResponse
    {
        $this->authorize('view', $budget);

        $progress = ($budget->spent / $budget->amount) * 100;

        return response()->json([
            'budget' => new BudgetResource($budget),
            'progress_percentage' => round($progress, 2),
            'remaining_amount' => $budget->amount - $budget->spent,
        ]);
    }
}
