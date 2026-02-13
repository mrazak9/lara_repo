@extends('layouts.dashboard')

@section('title', 'Subjects')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Subjects</h2>
        <p class="text-muted mb-0">Kelola master data subject.</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.admin.subjects.store') }}" class="row g-2">
                @csrf
                <div class="col-md-6">
                    <input type="text" name="term" class="form-control @error('term') is-invalid @enderror" placeholder="Subject term" value="{{ old('term') }}" required>
                    @error('term')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <input type="text" name="scheme" class="form-control @error('scheme') is-invalid @enderror" placeholder="Scheme (default local)" value="{{ old('scheme') }}">
                    @error('scheme')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary" type="submit" data-loading-text="Adding...">Add</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Term</th>
                    <th>Scheme</th>
                    <th>Slug</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td>
                            <form method="post" action="{{ route('dashboard.admin.subjects.update', $subject->id) }}" class="d-flex gap-2">
                                @csrf
                                @method('put')
                                <input type="text" name="term" class="form-control form-control-sm" value="{{ $subject->term }}" required>
                                <input type="text" name="scheme" class="form-control form-control-sm" value="{{ $subject->scheme }}">
                                <button class="btn btn-sm btn-outline-primary" type="submit" data-loading-text="Saving...">Save</button>
                            </form>
                        </td>
                        <td>{{ $subject->scheme }}</td>
                        <td>{{ $subject->slug }}</td>
                        <td class="text-end">
                            <form method="post" action="{{ route('dashboard.admin.subjects.destroy', $subject->id) }}">
                                @csrf
                                @method('delete')
                                <button class="btn btn-sm btn-outline-danger" type="submit" data-loading-text="Deleting...">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="table-empty">
                            <strong>Belum ada subject term.</strong>
                            Isi subject awal agar proses klasifikasi deposit lebih konsisten di tahap review.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($subjects->hasPages())
            <div class="card-footer">{{ $subjects->links() }}</div>
        @endif
    </div>
@endsection
