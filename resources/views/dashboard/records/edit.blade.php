@extends('layouts.dashboard')

@section('title', 'Edit Record')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Edit Record</h2>
        <p class="text-muted mb-0">{{ $item->title }}</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.records.update', $item->id) }}" class="row g-3">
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
                    <textarea name="abstract" rows="6" class="form-control @error('abstract') is-invalid @enderror">{{ old('abstract', $item->abstract) }}</textarea>
                    @error('abstract')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 form-actions">
                    <button class="btn btn-primary" type="submit" data-loading-text="Saving...">Save</button>
                    <a href="{{ route('dashboard.records.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
