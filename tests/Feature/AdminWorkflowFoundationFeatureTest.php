<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\WorkflowState;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWorkflowFoundationFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_seeded_items_have_admin_workflow_fields_initialized(): void
    {
        $item = Item::query()->where('status', 'published')->firstOrFail();

        $this->assertNotNull($item->owner_user_id);
        $this->assertTrue($item->is_slug_locked);
        $this->assertSame(WorkflowState::Published, $item->workflow_state);
        $this->assertNotNull($item->published_at);
    }

    public function test_user_role_is_cast_to_enum(): void
    {
        $user = User::factory()->create(['role' => UserRole::Reviewer]);

        $this->assertSame(UserRole::Reviewer, $user->role);
        $this->assertTrue($user->hasRole(UserRole::Reviewer));
    }
}

