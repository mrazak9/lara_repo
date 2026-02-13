@extends('layouts.dashboard')

@section('title', 'Create Deposit')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Create Deposit</h2>
        <p class="text-muted mb-0">Langkah 1/5 - Basic metadata.</p>
    </div>

    @include('dashboard.deposits.wizard._steps', ['currentStep' => 1])

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.deposits.store') }}" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Abstract</label>
                    <textarea name="abstract" class="form-control @error('abstract') is-invalid @enderror" rows="5">{{ old('abstract') }}</textarea>
                    @error('abstract')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Issued Year</label>
                    <input type="number" name="issued_year" class="form-control @error('issued_year') is-invalid @enderror" value="{{ old('issued_year', $defaultYear) }}">
                    @error('issued_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Unit</label>
                    <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                        <option value="">- Select Unit -</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected((string) old('unit_id') === (string) $unit->id)>{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('unit_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Language</label>
                    <input type="text" name="language" class="form-control @error('language') is-invalid @enderror" value="{{ old('language', 'id') }}">
                    @error('language')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 form-actions">
                    <button type="submit" class="btn btn-primary" data-loading-text="Saving...">Save & Continue</button>
                    <a href="{{ route('dashboard.deposits.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
