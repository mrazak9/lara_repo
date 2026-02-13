@extends('layouts.dashboard')

@section('title', 'Review Item')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Review Submission</h2>
        <p class="text-muted mb-0">{{ $item->title }}</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Owner</dt>
                <dd class="col-sm-9">{{ $item->owner?->name ?? '-' }}</dd>
                <dt class="col-sm-3">Unit</dt>
                <dd class="col-sm-9">{{ $item->unit?->name ?? '-' }}</dd>
                <dt class="col-sm-3">Workflow</dt>
                <dd class="col-sm-9">{{ $item->workflow_state?->value ?? '-' }}</dd>
            </dl>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.review.decide', $item->id) }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">Decision</label>
                    <select name="decision" class="form-select @error('decision') is-invalid @enderror" required>
                        <option value="">- Select -</option>
                        <option value="approve" @selected(old('decision') === 'approve')>Approve</option>
                        <option value="request_revision" @selected(old('decision') === 'request_revision')>Request Revision</option>
                        <option value="reject" @selected(old('decision') === 'reject')>Reject</option>
                    </select>
                    @error('decision')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Comment</label>
                    <textarea name="comment" rows="5" class="form-control @error('comment') is-invalid @enderror">{{ old('comment') }}</textarea>
                    @error('comment')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Comment wajib saat Request Revision.</div>
                </div>
                <div class="col-12 form-actions">
                    <button class="btn btn-primary" type="submit" data-loading-text="Submitting...">Submit Decision</button>
                    <a href="{{ route('dashboard.review.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
