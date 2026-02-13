@extends('layouts.dashboard')

@section('title', 'Units')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Units</h2>
        <p class="text-muted mb-0">Kelola master data unit/prodi.</p>
    </div>

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.admin.units.store') }}" class="row g-2">
                @csrf
                <div class="col-md-8">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Unit name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4 d-grid">
                    <button class="btn btn-primary" type="submit" data-loading-text="Adding...">Add Unit</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($units as $unit)
                    <tr>
                        <td>
                            <form method="post" action="{{ route('dashboard.admin.units.update', $unit->id) }}" class="d-flex gap-2">
                                @csrf
                                @method('put')
                                <input type="text" name="name" class="form-control form-control-sm" value="{{ $unit->name }}" required>
                                <button class="btn btn-sm btn-outline-primary" type="submit" data-loading-text="Saving...">Save</button>
                            </form>
                        </td>
                        <td>{{ $unit->slug }}</td>
                        <td class="text-end">
                            <form method="post" action="{{ route('dashboard.admin.units.destroy', $unit->id) }}">
                                @csrf
                                @method('delete')
                                <button class="btn btn-sm btn-outline-danger" type="submit" data-loading-text="Deleting...">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="table-empty">
                            <strong>Belum ada unit/prodi.</strong>
                            Tambahkan unit terlebih dulu agar depositor dapat memilih afiliasi metadata dengan benar.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($units->hasPages())
            <div class="card-footer">{{ $units->links() }}</div>
        @endif
    </div>
@endsection
