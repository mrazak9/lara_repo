<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAccessFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_depositor_can_open_dashboard_and_my_deposits(): void
    {
        $depositor = User::query()->where('email', 'depositor@example.com')->firstOrFail();
        $this->actingAs($depositor);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard');

        $this->get('/dashboard/deposits')
            ->assertOk()
            ->assertSee('My Deposits');
    }

    public function test_reviewer_is_forbidden_to_open_my_deposits_page(): void
    {
        $reviewer = User::factory()->create([
            'role' => UserRole::Reviewer,
        ]);
        $this->actingAs($reviewer);

        $this->get('/dashboard/deposits')
            ->assertForbidden();
    }
}

