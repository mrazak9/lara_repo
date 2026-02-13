<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible_for_guest(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Dashboard');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'reviewer@example.com',
            'password' => 'password',
            'role' => UserRole::Reviewer,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'reviewer@example.com',
            'password' => 'password',
            'role' => UserRole::Reviewer,
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'reviewer@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Depositor,
        ]);

        $this->actingAs($user);

        $this->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}

