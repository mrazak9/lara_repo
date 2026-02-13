<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowState;
use App\Models\Item;
use App\Models\ItemActivityLog;
use App\Support\ItemWorkflow;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardPublishController extends Controller
{
    public function show(Item $item): View
    {
        $item->load(['unit', 'files', 'people', 'subjects']);

        $hasPrimaryFile = $item->files->contains(fn ($file) => $file->label === 'primary');
        $isMetadataComplete = filled($item->title) && filled($item->abstract) && filled($item->unit_id);

        return view('dashboard.publish.show', [
            'item' => $item,
            'hasPrimaryFile' => $hasPrimaryFile,
            'isMetadataComplete' => $isMetadataComplete,
        ]);
    }

    public function publish(Request $request, Item $item): RedirectResponse
    {
        $from = $item->workflow_state ?? WorkflowState::Draft;
        $to = WorkflowState::Published;

        if (! ItemWorkflow::canTransition($from, $to)) {
            return back()->withErrors([
                'workflow' => 'Item belum siap untuk dipublish.',
            ]);
        }

        $hasPrimaryFile = $item->files()->where('label', 'primary')->exists();
        if (! $hasPrimaryFile || blank($item->title) || blank($item->abstract) || blank($item->unit_id)) {
            return back()->withErrors([
                'publish' => 'Checklist publish belum terpenuhi (metadata dan file primary wajib).',
            ]);
        }

        $item->update([
            'workflow_state' => $to,
            'published_at' => now(),
            'withdrawn_at' => null,
            'is_slug_locked' => true,
            'status' => 'published',
            'visibility' => 'public',
        ]);

        $this->logActivity($item, $request, 'published', $from, $to);

        return back()->with('status', 'Item berhasil dipublish.');
    }

    public function withdraw(Request $request, Item $item): RedirectResponse
    {
        $from = $item->workflow_state ?? WorkflowState::Draft;
        $to = WorkflowState::Withdrawn;

        if (! ItemWorkflow::canTransition($from, $to)) {
            return back()->withErrors([
                'workflow' => 'Item tidak dapat di-withdraw pada state saat ini.',
            ]);
        }

        $item->update([
            'workflow_state' => $to,
            'withdrawn_at' => now(),
            'status' => 'draft',
            'visibility' => 'private',
            'is_slug_locked' => true,
        ]);

        $this->logActivity($item, $request, 'withdrawn', $from, $to);

        return back()->with('status', 'Item berhasil di-withdraw.');
    }

    private function logActivity(
        Item $item,
        Request $request,
        string $action,
        ?WorkflowState $previousState,
        ?WorkflowState $newState,
        array $payload = []
    ): void {
        ItemActivityLog::query()->create([
            'item_id' => $item->id,
            'actor_user_id' => $request->user()?->id,
            'action' => $action,
            'previous_state' => $previousState?->value,
            'new_state' => $newState?->value,
            'payload_jsonb' => $payload,
        ]);
    }
}

