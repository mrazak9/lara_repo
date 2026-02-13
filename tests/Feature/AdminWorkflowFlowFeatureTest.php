<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\WorkflowState;
use App\Models\Item;
use App\Models\ItemActivityLog;
use App\Models\ItemReview;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWorkflowFlowFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_depositor_can_complete_wizard_and_submit_deposit(): void
    {
        $depositor = User::query()->where('email', 'depositor@example.com')->firstOrFail();
        $unit = Unit::query()->firstOrFail();
        $this->actingAs($depositor);
        Storage::fake('local');

        $this->post('/dashboard/deposits', [
            'title' => 'Draft Tahap 9',
            'abstract' => 'Abstrak draft tahap 9',
            'issued_year' => 2026,
            'unit_id' => $unit->id,
            'language' => 'id',
        ])->assertRedirect();

        $item = Item::query()->where('title', 'Draft Tahap 9')->firstOrFail();
        $this->assertSame(WorkflowState::Draft, $item->workflow_state);

        $this->post('/dashboard/deposits/' . $item->id . '/wizard/people', [
            'authors' => "Penulis Uji 1\nPenulis Uji 2",
            'advisors' => "Dosen Pembimbing 1",
        ])->assertRedirect('/dashboard/deposits/' . $item->id . '/wizard/subjects');

        $this->post('/dashboard/deposits/' . $item->id . '/wizard/subjects', [
            'subjects' => "Data Mining\nMachine Learning",
            'keywords' => 'repository, laravel, wizard',
        ])->assertRedirect('/dashboard/deposits/' . $item->id . '/wizard/files');

        $this->post('/dashboard/deposits/' . $item->id . '/wizard/files', [
            'uploaded_file' => UploadedFile::fake()->create('skripsi.pdf', 1200, 'application/pdf'),
            'label' => 'primary',
            'access' => 'open',
        ])->assertRedirect();

        $this->post('/dashboard/deposits/' . $item->id . '/submit')
            ->assertRedirect();

        $item->refresh();
        $this->assertSame(WorkflowState::Submitted, $item->workflow_state);
        $this->assertNotNull($item->submitted_at);

        $this->assertTrue(ItemActivityLog::query()
            ->where('item_id', $item->id)
            ->where('action', 'submitted')
            ->exists());
    }

    public function test_reviewer_can_approve_submitted_item(): void
    {
        $item = Item::query()
            ->where('workflow_state', WorkflowState::Draft->value)
            ->firstOrFail();

        $item->update([
            'workflow_state' => WorkflowState::Submitted,
            'submitted_at' => now(),
        ]);

        $reviewer = User::factory()->create([
            'role' => UserRole::Reviewer,
        ]);
        $this->actingAs($reviewer);

        $this->post('/dashboard/review/' . $item->id . '/decide', [
            'decision' => 'approve',
            'comment' => 'Layak diterbitkan.',
        ])->assertRedirect();

        $item->refresh();
        $this->assertSame(WorkflowState::Approved, $item->workflow_state);

        $this->assertTrue(ItemReview::query()
            ->where('item_id', $item->id)
            ->where('decision', 'approve')
            ->exists());
    }

    public function test_admin_can_publish_and_withdraw_item_with_tombstone_permalink(): void
    {
        $item = Item::query()->where('status', 'published')->firstOrFail();
        $item->update([
            'workflow_state' => WorkflowState::Approved,
            'status' => 'draft',
            'visibility' => 'private',
            'published_at' => null,
            'withdrawn_at' => null,
            'is_slug_locked' => false,
        ]);

        $admin = User::factory()->create([
            'role' => UserRole::AdminPerpus,
        ]);
        $this->actingAs($admin);

        $this->post('/dashboard/items/' . $item->id . '/publish')
            ->assertRedirect();

        $item->refresh();
        $this->assertSame(WorkflowState::Published, $item->workflow_state);
        $this->assertSame('published', $item->status);
        $this->assertSame('public', $item->visibility);
        $this->assertTrue($item->is_slug_locked);

        $this->post('/dashboard/items/' . $item->id . '/withdraw')
            ->assertRedirect();

        $item->refresh();
        $this->assertSame(WorkflowState::Withdrawn, $item->workflow_state);
        $this->assertNotNull($item->withdrawn_at);

        $this->get('/items/' . $item->slug)
            ->assertStatus(410)
            ->assertSee('Item Withdrawn');
    }
}
