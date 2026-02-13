@extends('layouts.dashboard')

@section('title', 'Wizard - Review & Submit')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Deposit Wizard</h2>
        <p class="text-muted mb-0">Step 5/5 - Review and submit.</p>
    </div>

    @include('dashboard.deposits.wizard._steps', ['currentStep' => 5])

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h3 class="h6">Metadata Summary</h3>
            <dl class="row mb-0">
                <dt class="col-sm-3">Title</dt>
                <dd class="col-sm-9">{{ $item->title }}</dd>
                <dt class="col-sm-3">Unit</dt>
                <dd class="col-sm-9">{{ $item->unit?->name ?? '-' }}</dd>
                <dt class="col-sm-3">Authors</dt>
                <dd class="col-sm-9">{{ $item->people->where('pivot.role', 'author')->pluck('name')->join(', ') ?: '-' }}</dd>
                <dt class="col-sm-3">Subjects</dt>
                <dd class="col-sm-9">{{ $item->subjects->pluck('term')->join(', ') ?: '-' }}</dd>
                <dt class="col-sm-3">Primary File</dt>
                <dd class="col-sm-9">{{ $item->files->firstWhere('label', 'primary')?->path ?? '-' }}</dd>
            </dl>
        </div>
    </div>

    <div class="alert {{ $isReadyForSubmit ? 'alert-success' : 'alert-warning' }}">
        {{ $isReadyForSubmit ? 'Checklist lengkap. Item siap disubmit.' : 'Checklist belum lengkap. Lengkapi semua langkah sebelum submit.' }}
    </div>

    <div class="form-actions">
        <a href="{{ route('dashboard.deposits.wizard.files', $item->id) }}" class="btn btn-outline-secondary">Back</a>
        <form method="post" action="{{ route('dashboard.deposits.submit', $item->id) }}">
            @csrf
            <button class="btn btn-primary" type="submit" data-loading-text="Submitting..." {{ $isReadyForSubmit ? '' : 'disabled' }}>Submit for Review</button>
        </form>
    </div>
@endsection
