<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        $data['email_verification_token'] = Str::random(60);

        return User::create($data);
    }

    /**
     * Attempt to authenticate a user
     */
    public function attempt(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    /**
     * Send password reset link
     */
    public function sendPasswordResetLink(string $email): void
    {
        Password::sendResetLink(['email' => $email]);
    }

    /**
     * Reset user password
     */
    public function resetPassword(array $data): void
    {
        Password::reset(
            $data,
            function (User $user, string $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );
    }

    /**
     * Verify email address
     */
    public function verifyEmail(User $user): void
    {
        $user->markEmailAsVerified();
    }

    /**
     * Send email verification
     */
    public function sendEmailVerification(User $user): void
    {
        $user->sendEmailVerificationNotification();
    }

    /**
     * Update user profile
     */
    public function updateProfile(User $user, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return $user->fresh();
    }

    /**
     * Deactivate user account
     */
    public function deactivateAccount(User $user): void
    {
        $user->update(['is_active' => false]);
    }

    /**
     * Reactivate user account
     */
    public function reactivateAccount(User $user): void
    {
        $user->update(['is_active' => true]);
    }
}






