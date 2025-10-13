<?php

namespace App\Services\Financial;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AccountService
{
    /**
     * Get all accounts for a user
     */
    public function getUserAccounts(User $user): Collection
    {
        return $user->accounts()->active()->get();
    }

    /**
     * Create a new account
     */
    public function createAccount(User $user, array $data): Account
    {
        $data['user_id'] = $user->id;
        $data['is_active'] = true;

        return Account::create($data);
    }

    /**
     * Update an existing account
     */
    public function updateAccount(Account $account, array $data): Account
    {
        $account->update($data);

        return $account->fresh();
    }

    /**
     * Delete an account
     */
    public function deleteAccount(Account $account): void
    {
        $account->update(['is_active' => false]);
    }

    /**
     * Sync account with external provider
     */
    public function syncAccount(Account $account): void
    {
        // Implementation for syncing with external financial providers
        // This would integrate with services like Plaid, Yodlee, etc.

        $account->update([
            'last_synced_at' => now(),
        ]);
    }

    /**
     * Get account balance
     */
    public function getAccountBalance(Account $account): float
    {
        return $account->balance;
    }

    /**
     * Calculate total balance for user
     */
    public function getTotalBalance(User $user): float
    {
        return $user->accounts()
            ->active()
            ->sum('balance');
    }

    /**
     * Get accounts by type
     */
    public function getAccountsByType(User $user, string $type): Collection
    {
        return $user->accounts()
            ->active()
            ->ofType($type)
            ->get();
    }

    /**
     * Update account balance
     */
    public function updateBalance(Account $account, float $balance): void
    {
        $account->update(['balance' => $balance]);
    }
}






