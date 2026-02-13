@extends('layouts.dashboard')

@section('title', 'Review Queue')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Review Queue</h2>
        <p class="text-muted mb-0">Daftar submission yang menunggu proses review.</p>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Owner</th>
                    <th>Workflow</th>
                    <th>Updated</th>
                    <th class="text-end">Action</th>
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
                        <td>{{ $item->updated_at?->format('Y-m-d H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('dashboard.review.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Review</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada item pada review queue.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="card-footer">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
