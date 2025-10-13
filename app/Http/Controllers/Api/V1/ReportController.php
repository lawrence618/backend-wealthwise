<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use \Illuminate\Foundation\Auth\Access\AuthorizesRequests;

    /**
     * Get financial overview report
     */
    public function overview(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $totalIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpenses = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        return response()->json([
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'net_worth' => $totalIncome - $totalExpenses,
        ]);
    }

    /**
     * Get expenses report
     */
    public function expenses(Request $request): JsonResponse
    {
        $expenses = Transaction::where('user_id', $request->user()->id)
            ->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();

        return response()->json([
            'data' => $expenses,
        ]);
    }

    /**
     * Get income report
     */
    public function income(Request $request): JsonResponse
    {
        $income = Transaction::where('user_id', $request->user()->id)
            ->where('type', 'income')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();

        return response()->json([
            'data' => $income,
        ]);
    }

    /**
     * Get categories report
     */
    public function categories(Request $request): JsonResponse
    {
        $categories = Transaction::where('user_id', $request->user()->id)
            ->selectRaw('category, type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('category', 'type')
            ->get();

        return response()->json([
            'data' => $categories,
        ]);
    }

    /**
     * Get trends report
     */
    public function trends(Request $request): JsonResponse
    {
        $trends = Transaction::where('user_id', $request->user()->id)
            ->selectRaw('DATE(date) as date, type, SUM(amount) as total')
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get();

        return response()->json([
            'data' => $trends,
        ]);
    }
}






