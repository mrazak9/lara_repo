@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    @php($role = auth()->user()?->role?->value)
    <div class="mb-4">
        <h2 class="h4 mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Ringkasan aktivitas deposit dan workflow repository.</p>
    </div>

    <div class="row g-3">
        @if(in_array($role, ['depositor', 'admin_perpus', 'super_admin'], true))
            <div class="col-sm-6 col-xl-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small text-uppercase">My Deposits</div>
                        <div class="display-6 fw-semibold">{{ $myItemsCount }}</div>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Submitted</div>
                    <div class="display-6 fw-semibold">{{ $submittedCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">In Review</div>
                    <div class="display-6 fw-semibold">{{ $inReviewCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase">Published</div>
                    <div class="display-6 fw-semibold">{{ $publishedCount }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
