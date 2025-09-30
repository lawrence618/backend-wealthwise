<?php

use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BudgetController;
use App\Http\Controllers\Api\V1\GoalController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes V1
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (no authentication required)
Route::prefix('v1')->group(function () {
    // Authentication routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// Protected routes (authentication required)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Authentication routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Account routes
    Route::apiResource('accounts', AccountController::class);
    Route::post('/accounts/{account}/sync', [AccountController::class, 'sync']);
    Route::get('/accounts/{account}/balance', [AccountController::class, 'balance']);

    // Transaction routes
    Route::apiResource('transactions', TransactionController::class);
    Route::get('/accounts/{account}/transactions', [TransactionController::class, 'byAccount']);
    Route::get('/transactions/categories', [TransactionController::class, 'categories']);

    // Budget routes
    Route::apiResource('budgets', BudgetController::class);
    Route::get('/budgets/{budget}/progress', [BudgetController::class, 'progress']);

    // Goal routes
    Route::apiResource('goals', GoalController::class);
    Route::get('/goals/{goal}/progress', [GoalController::class, 'progress']);

    // Notification routes
    Route::apiResource('notifications', NotificationController::class);
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);

    // Report routes
    Route::get('/reports/overview', [ReportController::class, 'overview']);
    Route::get('/reports/expenses', [ReportController::class, 'expenses']);
    Route::get('/reports/income', [ReportController::class, 'income']);
    Route::get('/reports/categories', [ReportController::class, 'categories']);
    Route::get('/reports/trends', [ReportController::class, 'trends']);
});
