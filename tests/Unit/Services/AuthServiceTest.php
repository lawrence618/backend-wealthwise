<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\Auth\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AuthService $authService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->authService = new AuthService;
    }

    public function test_register_creates_new_user(): void
    {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ];

        $user = $this->authService->register($data);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_register_hashes_password(): void
    {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'PlainTextPassword',
        ];

        $user = $this->authService->register($data);

        $this->assertNotEquals('PlainTextPassword', $user->password);
        $this->assertTrue(Hash::check('PlainTextPassword', $user->password));
    }

    public function test_register_generates_email_verification_token(): void
    {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ];

        $user = $this->authService->register($data);

        $this->assertNotNull($user->email_verification_token);
        $this->assertEquals(60, strlen($user->email_verification_token));
    }

    public function test_attempt_returns_true_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $result = $this->authService->attempt([
            'email' => 'test@example.com',
            'password' => 'Password123!',
        ]);

        $this->assertTrue($result);
        $this->assertTrue(Auth::check());
        $this->assertEquals($user->id, Auth::id());
    }

    public function test_attempt_returns_false_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $result = $this->authService->attempt([
            'email' => 'test@example.com',
            'password' => 'WrongPassword',
        ]);

        $this->assertFalse($result);
        $this->assertFalse(Auth::check());
    }

    public function test_attempt_returns_false_with_non_existent_email(): void
    {
        $result = $this->authService->attempt([
            'email' => 'nonexistent@example.com',
            'password' => 'Password123!',
        ]);

        $this->assertFalse($result);
        $this->assertFalse(Auth::check());
    }

    public function test_update_profile_updates_user_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'phone' => '1234567890',
        ]);

        $updatedUser = $this->authService->updateProfile($user, [
            'name' => 'New Name',
            'phone' => '0987654321',
        ]);

        $this->assertEquals('New Name', $updatedUser->name);
        $this->assertEquals('0987654321', $updatedUser->phone);
    }

    public function test_update_profile_hashes_new_password(): void
    {
        $user = User::factory()->create();

        $updatedUser = $this->authService->updateProfile($user, [
            'password' => 'NewPassword123!',
        ]);

        $this->assertTrue(Hash::check('NewPassword123!', $updatedUser->password));
    }

    public function test_deactivate_account_sets_is_active_to_false(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->authService->deactivateAccount($user);

        $user->refresh();
        $this->assertFalse($user->is_active);
    }

    public function test_reactivate_account_sets_is_active_to_true(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->authService->reactivateAccount($user);

        $user->refresh();
        $this->assertTrue($user->is_active);
    }

    public function test_verify_email_marks_email_as_verified(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);

        $this->authService->verifyEmail($user);

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
    }
}
