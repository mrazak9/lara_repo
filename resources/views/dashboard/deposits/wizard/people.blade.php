@extends('layouts.dashboard')

@section('title', 'Wizard - People')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Deposit Wizard</h2>
        <p class="text-muted mb-0">Step 2/5 - People (author/advisor).</p>
    </div>

    @include('dashboard.deposits.wizard._steps', ['currentStep' => 2])

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.deposits.wizard.people.store', $item->id) }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">Authors (required)</label>
                    <textarea name="authors" rows="8" class="form-control @error('authors') is-invalid @enderror" required>{{ old('authors', $authors) }}</textarea>
                    @error('authors')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Satu nama per baris.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Advisors (optional)</label>
                    <textarea name="advisors" rows="8" class="form-control @error('advisors') is-invalid @enderror">{{ old('advisors', $advisors) }}</textarea>
                    @error('advisors')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Satu nama per baris.</div>
                </div>
                <div class="col-12 form-actions">
                    <a href="{{ route('dashboard.deposits.show', $item->id) }}" class="btn btn-outline-secondary">Back</a>
                    <button class="btn btn-primary" type="submit" data-loading-text="Saving...">Save & Continue</button>
                </div>
            </form>
        </div>
    </div>
@endsection
