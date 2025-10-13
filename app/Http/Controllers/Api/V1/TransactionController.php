<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * Display a listing of transactions
     */
    public function index(Request $request): JsonResponse
    {
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->with('account')
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => TransactionResource::collection($transactions),
        ]);
    }

    /**
     * Get transactions by account
     */
    public function byAccount(Request $request, $accountId): JsonResponse
    {
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->where('account_id', $accountId)
            ->with('account')
            ->latest()
            ->paginate(15);

        return response()->json([
            'data' => TransactionResource::collection($transactions),
        ]);
    }

    /**
     * Get transaction categories
     */
    public function categories(): JsonResponse
    {
        $categories = Transaction::distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return response()->json([
            'data' => $categories,
        ]);
    }
}






