<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemActivityLog;
use App\Models\Unit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRecordController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::query()->with(['owner', 'unit']);

        $search = trim((string) $request->query('q', ''));
        $workflow = (string) $request->query('workflow_state', '');
        $status = (string) $request->query('status', '');
        $visibility = (string) $request->query('visibility', '');

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner
                    ->where('title', 'ILIKE', '%' . $search . '%')
                    ->orWhere('slug', 'ILIKE', '%' . $search . '%');
            });
        }

        if ($workflow !== '') {
            $query->where('workflow_state', $workflow);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($visibility !== '') {
            $query->where('visibility', $visibility);
        }

        $items = $query
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('dashboard.records.index', [
            'items' => $items,
            'filters' => [
                'q' => $search,
                'workflow_state' => $workflow,
                'status' => $status,
                'visibility' => $visibility,
            ],
        ]);
    }

    public function edit(Item $item): View
    {
        return view('dashboard.records.edit', [
            'item' => $item,
            'units' => Unit::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:items,slug,' . $item->id],
            'abstract' => ['nullable', 'string'],
            'issued_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'unit_id' => ['nullable', 'uuid', 'exists:units,id'],
            'language' => ['nullable', 'string', 'max:16'],
        ]);

        $payload = [
            'title' => $validated['title'],
            'abstract' => $validated['abstract'] ?? null,
            'issued_at' => isset($validated['issued_year']) ? sprintf('%d-01-01', (int) $validated['issued_year']) : null,
            'unit_id' => $validated['unit_id'] ?? null,
            'language' => $validated['language'] ?? 'id',
        ];

        if (! $item->is_slug_locked && ! empty($validated['slug'])) {
            $payload['slug'] = $validated['slug'];
        }

        $item->update($payload);

        ItemActivityLog::query()->create([
            'item_id' => $item->id,
            'actor_user_id' => $request->user()?->id,
            'action' => 'metadata_edited_by_admin',
            'previous_state' => $item->workflow_state?->value,
            'new_state' => $item->workflow_state?->value,
            'payload_jsonb' => [
                'title' => $item->title,
            ],
        ]);

        return back()->with('status', 'Record berhasil diperbarui.');
    }
}

