@extends('layouts.dashboard')

@section('title', 'Publish Item')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Publish Item</h2>
        <p class="text-muted mb-0">{{ $item->title }}</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-header">Publish Checklist</div>
        <div class="card-body">
            <ul class="mb-0">
                <li>Metadata complete: <strong>{{ $isMetadataComplete ? 'Yes' : 'No' }}</strong></li>
                <li>Primary file uploaded: <strong>{{ $hasPrimaryFile ? 'Yes' : 'No' }}</strong></li>
                <li>Current workflow: <strong>{{ $item->workflow_state?->value ?? '-' }}</strong></li>
                <li>Slug: <code>{{ $item->slug }}</code></li>
            </ul>
        </div>
    </div>

    <div class="form-actions">
        <form method="post" action="{{ route('dashboard.publish.store', $item->id) }}">
            @csrf
            <button class="btn btn-success" type="submit" data-loading-text="Publishing...">Publish Now</button>
        </form>

        @if($item->workflow_state?->value === 'published')
            <form method="post" action="{{ route('dashboard.publish.withdraw', $item->id) }}">
                @csrf
                <button class="btn btn-outline-danger" type="submit" data-loading-text="Withdrawing...">Withdraw</button>
            </form>
        @endif
    </div>
@endsection
