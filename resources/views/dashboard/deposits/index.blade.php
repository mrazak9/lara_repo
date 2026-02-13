@extends('layouts.dashboard')

@section('title', 'My Deposits')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-1">My Deposits</h2>
            <p class="text-muted mb-0">Daftar item milik Anda dan status workflow terkini.</p>
        </div>
        <a href="{{ route('dashboard.deposits.create') }}" class="btn btn-primary">Create Deposit</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Updated At</th>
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
                        <td>
                            @include('dashboard.partials.workflow-badge', ['state' => $item->workflow_state?->value ?? (string) $item->workflow_state])
                        </td>
                        <td>{{ $item->updated_at?->format('Y-m-d H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('dashboard.deposits.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada deposit.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="card-footer">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
