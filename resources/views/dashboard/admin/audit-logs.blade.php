@extends('layouts.dashboard')

@section('title', 'Audit Logs')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Audit Logs</h2>
        <p class="text-muted mb-0">Riwayat aksi penting pada workflow item.</p>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" class="row g-2">
                <div class="col-md-2">
                    <label class="form-label small mb-1">Action</label>
                    <input type="text" name="action" class="form-control" placeholder="action" value="{{ $filters['action'] }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Actor Email</label>
                    <input type="text" name="actor_email" class="form-control" placeholder="actor email" value="{{ $filters['actor_email'] }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Item Slug</label>
                    <input type="text" name="item_slug" class="form-control" placeholder="item slug" value="{{ $filters['item_slug'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Date From</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Date To</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] }}">
                </div>
                <div class="col-12 d-grid">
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
                    <th>Time</th>
                    <th>Action</th>
                    <th>Item</th>
                    <th>Actor</th>
                    <th>State</th>
                </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td><code>{{ $log->action }}</code></td>
                        <td>{{ $log->item?->slug ?? '-' }}</td>
                        <td>{{ $log->actor?->email ?? '-' }}</td>
                        <td>
                            @include('dashboard.partials.workflow-badge', ['state' => (string) ($log->previous_state ?? '')])
                            <span class="mx-1 text-muted">→</span>
                            @include('dashboard.partials.workflow-badge', ['state' => (string) ($log->new_state ?? '')])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">
                            <strong>Belum ada audit log yang cocok.</strong>
                            Coba longgarkan filter atau lakukan aksi workflow untuk mulai melihat jejak aktivitas.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="card-footer">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
