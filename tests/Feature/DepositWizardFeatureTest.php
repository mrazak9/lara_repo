<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\File;
use App\Models\Item;
use App\Models\ItemActivityLog;
use App\Models\User;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositWizardFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_depositor_can_open_all_wizard_steps(): void
    {
        $depositor = User::query()->where('email', 'depositor@example.com')->firstOrFail();
        $item = Item::query()->where('owner_user_id', $depositor->id)->where('status', 'draft')->firstOrFail();
        $this->actingAs($depositor);

        $this->get('/dashboard/deposits/' . $item->id)->assertOk()->assertSee('Step 1: Basic Metadata');
        $this->get('/dashboard/deposits/' . $item->id . '/wizard/people')->assertOk()->assertSee('Step 2: People');
        $this->get('/dashboard/deposits/' . $item->id . '/wizard/subjects')->assertOk()->assertSee('Step 3: Subjects & Keywords');
        $this->get('/dashboard/deposits/' . $item->id . '/wizard/files')->assertOk()->assertSee('Step 4: Upload Files');
        $this->get('/dashboard/deposits/' . $item->id . '/wizard/review')->assertOk()->assertSee('Step 5: Review & Submit');
    }

    public function test_submit_is_rejected_when_wizard_checklist_is_incomplete(): void
    {
        $depositor = User::query()->where('email', 'depositor@example.com')->firstOrFail();
        $item = Item::query()->where('owner_user_id', $depositor->id)->where('status', 'draft')->firstOrFail();
        $this->actingAs($depositor);

        $this->post('/dashboard/deposits/' . $item->id . '/submit')
            ->assertSessionHasErrors('workflow');
    }

    public function test_non_owner_cannot_access_deposit_wizard(): void
    {
        $depositor = User::query()->where('email', 'depositor@example.com')->firstOrFail();
        $item = Item::query()->where('owner_user_id', $depositor->id)->where('status', 'draft')->firstOrFail();

        $other = User::factory()->create(['role' => UserRole::Depositor]);
        $this->actingAs($other);

        $this->get('/dashboard/deposits/' . $item->id . '/wizard/people')->assertForbidden();
    }

    public function test_embargo_change_is_logged_in_audit_log(): void
    {
        $depositor = User::query()->where('email', 'depositor@example.com')->firstOrFail();
        $item = Item::query()->where('owner_user_id', $depositor->id)->where('status', 'draft')->firstOrFail();
        $file = File::query()->create([
            'item_id' => $item->id,
            'path' => 'items/' . $item->slug . '/draft.pdf',
            'mime' => 'application/pdf',
            'size' => 123456,
            'checksum' => null,
            'access' => 'open',
            'embargo_until' => null,
            'label' => 'primary',
        ]);

        $this->actingAs($depositor);

        $this->patch('/dashboard/deposits/' . $item->id . '/wizard/files/' . $file->id, [
            'label' => $file->label,
            'access' => 'embargo',
            'embargo_until' => now()->addDays(30)->format('Y-m-d'),
        ])->assertRedirect();

        $file->refresh();
        $this->assertSame('embargo', $file->access);
        $this->assertNotNull($file->embargo_until);

        $this->assertTrue(
            ItemActivityLog::query()
                ->where('item_id', $item->id)
                ->where('action', 'embargo_changed')
                ->exists()
        );
    }
}
