<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAccountRequest;
use App\Http\Requests\Api\V1\UpdateAccountRequest;
use App\Http\Resources\Api\V1\AccountResource;
use App\Models\Account;
use App\Services\Financial\AccountService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private AccountService $accountService
    ) {}

    /**
     * Display a listing of the user's accounts
     */
    public function index(Request $request): JsonResponse
    {
        $accounts = $this->accountService->getUserAccounts($request->user());

        return response()->json([
            'data' => AccountResource::collection($accounts),
        ]);
    }

    /**
     * Store a newly created account
     */
    public function store(StoreAccountRequest $request): JsonResponse
    {
        $account = $this->accountService->createAccount($request->user(), $request->validated());

        return response()->json([
            'message' => 'Account created successfully',
            'data' => new AccountResource($account),
        ], 201);
    }

    /**
     * Display the specified account
     */
    public function show(Account $account): JsonResponse
    {
        $this->authorize('view', $account);

        return response()->json([
            'data' => new AccountResource($account),
        ]);
    }

    /**
     * Update the specified account
     */
    public function update(UpdateAccountRequest $request, Account $account): JsonResponse
    {
        $this->authorize('update', $account);

        $account = $this->accountService->updateAccount($account, $request->validated());

        return response()->json([
            'message' => 'Account updated successfully',
            'data' => new AccountResource($account),
        ]);
    }

    /**
     * Remove the specified account
     */
    public function destroy(Account $account): JsonResponse
    {
        $this->authorize('delete', $account);

        $this->accountService->deleteAccount($account);

        return response()->json([
            'message' => 'Account deleted successfully',
        ]);
    }

    /**
     * Sync account data with external provider
     */
    public function sync(Account $account): JsonResponse
    {
        $this->authorize('update', $account);

        $this->accountService->syncAccount($account);

        return response()->json([
            'message' => 'Account synced successfully',
        ]);
    }

    /**
     * Get account balance
     */
    public function balance(Account $account): JsonResponse
    {
        $this->authorize('view', $account);

        $balance = $this->accountService->getAccountBalance($account);

        return response()->json([
            'balance' => $balance,
            'currency' => $account->currency,
        ]);
    }
}
