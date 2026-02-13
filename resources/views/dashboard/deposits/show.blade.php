@extends('layouts.dashboard')

@section('title', 'Deposit Detail')

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h2 class="h4 mb-1">Deposit Detail</h2>
            <p class="text-muted mb-0">Wizard Step 1/5 - Basic metadata.</p>
        </div>
        <span class="badge text-bg-secondary">{{ $item->workflow_state?->value ?? '-' }}</span>
    </div>

    @include('dashboard.deposits.wizard._steps', ['currentStep' => 1])

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.deposits.update', $item->id) }}" class="row g-3">
                @csrf
                @method('put')
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $item->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $item->slug) }}" {{ $item->is_slug_locked ? 'disabled' : '' }}>
                    @if($item->is_slug_locked)
                        <div class="form-text">Slug terkunci setelah publish.</div>
                    @endif
                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Issued Year</label>
                    <input type="number" name="issued_year" class="form-control @error('issued_year') is-invalid @enderror" value="{{ old('issued_year', $item->issued_at?->format('Y')) }}">
                    @error('issued_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Language</label>
                    <input type="text" name="language" class="form-control @error('language') is-invalid @enderror" value="{{ old('language', $item->language) }}">
                    @error('language')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Unit</label>
                    <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                        <option value="">- Select Unit -</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected((string) old('unit_id', $item->unit_id) === (string) $unit->id)>{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('unit_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Abstract</label>
                    <textarea name="abstract" class="form-control @error('abstract') is-invalid @enderror" rows="6">{{ old('abstract', $item->abstract) }}</textarea>
                    @error('abstract')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 form-actions">
                    <button type="submit" class="btn btn-primary" data-loading-text="Saving...">Save Changes</button>
                    <a href="{{ route('dashboard.deposits.wizard.people', $item->id) }}" class="btn btn-outline-primary">Next: People</a>
                    <a href="{{ route('dashboard.deposits.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>

    @if(in_array($item->workflow_state?->value, ['draft', 'needs_revision'], true))
        <a href="{{ route('dashboard.deposits.wizard.review', $item->id) }}" class="btn btn-success">Go to Review Step</a>
    @endif
@endsection
