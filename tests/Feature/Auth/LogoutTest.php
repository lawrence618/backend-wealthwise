<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/logout');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Logout successful',
            ]);

        $this->assertGuest();
    }

    public function test_unauthenticated_user_cannot_logout(): void
    {
        $response = $this->postJson('/api/v1/logout');

        $response->assertStatus(401);
    }

    public function test_session_is_invalidated_on_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);
        $this->assertAuthenticated();

        $this->postJson('/api/v1/logout');

        $this->assertGuest();
    }

    public function test_user_cannot_access_protected_routes_after_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $this->postJson('/api/v1/logout')
            ->assertStatus(200);

        // Try to access a protected route
        $response = $this->getJson('/api/v1/me');

        $response->assertStatus(401);
    }
}
