@extends('layouts.dashboard')

@section('title', 'Profile')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Profile</h2>
        <p class="text-muted mb-0">Perbarui data akun Anda.</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.profile.update') }}" class="row g-3">
                @csrf
                @method('put')
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password (optional)</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <div class="col-12 form-actions">
                    <button class="btn btn-primary" type="submit" data-loading-text="Saving...">Save Profile</button>
                </div>
            </form>
        </div>
    </div>
@endsection
