<?php

namespace App\Http\Controllers;

use App\Enums\ReviewDecision;
use App\Enums\WorkflowState;
use App\Models\Item;
use App\Models\ItemActivityLog;
use App\Models\ItemReview;
use App\Support\ItemWorkflow;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardReviewController extends Controller
{
    public function index(): View
    {
        $items = Item::query()
            ->with('owner')
            ->whereIn('workflow_state', [WorkflowState::Submitted->value, WorkflowState::InReview->value])
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('dashboard.review.index', [
            'items' => $items,
        ]);
    }

    public function show(Item $item): View
    {
        return view('dashboard.review.show', [
            'item' => $item->load(['owner', 'unit', 'reviews.reviewer']),
        ]);
    }

    public function decide(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject,request_revision'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,request_revision'],
        ]);

        $from = $item->workflow_state ?? WorkflowState::Draft;

        if ($from === WorkflowState::Submitted) {
            $item->update(['workflow_state' => WorkflowState::InReview]);
            $this->logActivity($item, $request, 'moved_to_in_review', WorkflowState::Submitted, WorkflowState::InReview);
            $from = WorkflowState::InReview;
            $item->refresh();
        }

        $decision = ReviewDecision::from($validated['decision']);
        $targetState = match ($decision) {
            ReviewDecision::Approve => WorkflowState::Approved,
            ReviewDecision::Reject => WorkflowState::Rejected,
            ReviewDecision::RequestRevision => WorkflowState::NeedsRevision,
        };

        if (! ItemWorkflow::canTransition($from, $targetState)) {
            return back()->withErrors([
                'workflow' => 'Transisi workflow tidak valid untuk keputusan ini.',
            ]);
        }

        ItemReview::query()->create([
            'item_id' => $item->id,
            'reviewer_user_id' => $request->user()?->id,
            'decision' => $decision,
            'comment' => $validated['comment'] ?? null,
        ]);

        $item->update([
            'workflow_state' => $targetState,
            'status' => 'draft',
            'visibility' => 'private',
        ]);

        $this->logActivity($item, $request, 'review_' . $decision->value, $from, $targetState, [
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('status', 'Keputusan review berhasil disimpan.');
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

