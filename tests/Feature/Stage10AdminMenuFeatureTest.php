<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Stage10AdminMenuFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_user_can_update_own_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'profile@example.com',
            'password' => 'password123',
            'role' => UserRole::Depositor,
        ]);

        $this->actingAs($user);

        $this->put('/dashboard/profile', [
            'name' => 'Profile Updated',
            'email' => 'profile-updated@example.com',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('Profile Updated', $user->name);
        $this->assertSame('profile-updated@example.com', $user->email);
    }

    public function test_reviewer_cannot_access_admin_menu_routes(): void
    {
        $reviewer = User::factory()->create(['role' => UserRole::Reviewer]);
        $this->actingAs($reviewer);

        $this->get('/dashboard/items')->assertForbidden();
        $this->get('/dashboard/admin/users')->assertForbidden();
    }

    public function test_admin_can_access_manage_records_and_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => UserRole::AdminPerpus]);
        $item = Item::query()->firstOrFail();
        $this->actingAs($admin);

        $this->get('/dashboard/items')->assertOk()->assertSee('Manage Records');
        $this->get('/dashboard/items/' . $item->id . '/edit')->assertOk()->assertSee('Edit Record');
        $this->get('/dashboard/admin/users')->assertOk()->assertSee('Users & Roles');
        $this->get('/dashboard/admin/units')->assertOk()->assertSee('Units');
        $this->get('/dashboard/admin/subjects')->assertOk()->assertSee('Subjects');
        $this->get('/dashboard/admin/audit-logs')->assertOk()->assertSee('Audit Logs');
    }

    public function test_dashboard_sidebar_is_role_aware_for_reviewer(): void
    {
        $reviewer = User::factory()->create(['role' => UserRole::Reviewer]);
        $this->actingAs($reviewer);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Review Queue')
            ->assertSee('Profile')
            ->assertDontSee('My Deposits')
            ->assertDontSee('Manage Records')
            ->assertDontSee('Users & Roles');
    }
}

