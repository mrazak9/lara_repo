@extends('layouts.dashboard')

@section('title', 'Manage Records')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Manage Records</h2>
        <p class="text-muted mb-0">Kelola records untuk publish workflow dan metadata.</p>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" class="row g-2">
                <div class="col-md-4">
                    <label class="form-label small mb-1">Search</label>
                    <input type="text" name="q" class="form-control" placeholder="Search title/slug" value="{{ $filters['q'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Workflow</label>
                    <input type="text" name="workflow_state" class="form-control" placeholder="workflow" value="{{ $filters['workflow_state'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">status</option>
                        <option value="draft" @selected($filters['status'] === 'draft')>draft</option>
                        <option value="published" @selected($filters['status'] === 'published')>published</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Visibility</label>
                    <select name="visibility" class="form-select">
                        <option value="">visibility</option>
                        <option value="private" @selected($filters['visibility'] === 'private')>private</option>
                        <option value="public" @selected($filters['visibility'] === 'public')>public</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <label class="form-label small mb-1 opacity-0">Apply</label>
                    <button class="btn btn-outline-primary" type="submit">Apply Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Owner</th>
                    <th>Workflow</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $item->title }}</div>
                            <div class="small text-muted">{{ $item->slug }}</div>
                        </td>
                        <td>{{ $item->owner?->name ?? '-' }}</td>
                        <td>@include('dashboard.partials.workflow-badge', ['state' => $item->workflow_state?->value ?? (string) $item->workflow_state])</td>
                        <td>
                            <span class="badge text-bg-light border text-dark">{{ $item->status }}</span>
                            <span class="badge text-bg-light border text-dark">{{ $item->visibility }}</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('dashboard.records.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                @if(in_array($item->workflow_state?->value ?? $item->workflow_state, ['approved', 'published'], true))
                                    <a href="{{ route('dashboard.publish.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Publish</a>
                                @endif
                                @if(in_array($item->workflow_state?->value ?? $item->workflow_state, ['submitted', 'in_review'], true))
                                    <a href="{{ route('dashboard.review.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada records.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="card-footer">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
