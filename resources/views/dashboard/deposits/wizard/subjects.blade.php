@extends('layouts.dashboard')

@section('title', 'Wizard - Subjects')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Deposit Wizard</h2>
        <p class="text-muted mb-0">Step 3/5 - Subjects & keywords.</p>
    </div>

    @include('dashboard.deposits.wizard._steps', ['currentStep' => 3])

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.deposits.wizard.subjects.store', $item->id) }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">Subjects (required)</label>
                    <textarea name="subjects" rows="8" class="form-control @error('subjects') is-invalid @enderror" required>{{ old('subjects', $subjects) }}</textarea>
                    @error('subjects')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Satu subjek per baris.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keywords</label>
                    <textarea name="keywords" rows="8" class="form-control @error('keywords') is-invalid @enderror">{{ old('keywords', $keywords) }}</textarea>
                    @error('keywords')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Pisahkan dengan koma (,).</div>
                </div>
                <div class="col-12 form-actions">
                    <a href="{{ route('dashboard.deposits.wizard.people', $item->id) }}" class="btn btn-outline-secondary">Back</a>
                    <button class="btn btn-primary" type="submit" data-loading-text="Saving...">Save & Continue</button>
                </div>
            </form>
        </div>
    </div>
@endsection
