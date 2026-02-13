@extends('layouts.dashboard')

@section('title', 'Wizard - Upload Files')

@section('content')
    <div class="mb-4">
        <h2 class="h4 mb-1">Deposit Wizard</h2>
        <p class="text-muted mb-0">Step 4/5 - Upload files (primary PDF required).</p>
    </div>

    @include('dashboard.deposits.wizard._steps', ['currentStep' => 4])

    @include('dashboard.partials.alerts')

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="post" action="{{ route('dashboard.deposits.wizard.files.store', $item->id) }}" class="row g-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">PDF File</label>
                    <input type="file" name="uploaded_file" class="form-control @error('uploaded_file') is-invalid @enderror" accept="application/pdf" required>
                    @error('uploaded_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Label</label>
                    <select name="label" class="form-select @error('label') is-invalid @enderror" required>
                        <option value="primary" @selected(old('label', 'primary') === 'primary')>primary</option>
                        <option value="attachment" @selected(old('label') === 'attachment')>attachment</option>
                    </select>
                    @error('label')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Access</label>
                    <select name="access" class="form-select @error('access') is-invalid @enderror" required>
                        <option value="open" @selected(old('access', 'open') === 'open')>open</option>
                        <option value="embargo" @selected(old('access') === 'embargo')>embargo</option>
                    </select>
                    @error('access')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Embargo Until</label>
                    <input type="date" name="embargo_until" class="form-control @error('embargo_until') is-invalid @enderror" value="{{ old('embargo_until') }}">
                    @error('embargo_until')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit" data-loading-text="Uploading...">Upload File</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Label</th>
                    <th>Path</th>
                    <th>Access</th>
                    <th>Embargo Until</th>
                    <th>Size</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($item->files as $file)
                    <tr>
                        <td>{{ $file->label }}</td>
                        <td class="small text-muted">{{ $file->path }}</td>
                        <td>{{ $file->access }}</td>
                        <td>{{ $file->embargo_until?->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ number_format(($file->size ?? 0) / 1024, 1) }} KB</td>
                        <td class="text-end">
                            <form method="post" action="{{ route('dashboard.deposits.wizard.files.update', [$item->id, $file->id]) }}" class="d-flex flex-wrap gap-1 justify-content-end mb-1">
                                @csrf
                                @method('patch')
                                <select name="label" class="form-select form-select-sm" style="width:auto">
                                    <option value="primary" @selected($file->label === 'primary')>primary</option>
                                    <option value="attachment" @selected($file->label === 'attachment')>attachment</option>
                                </select>
                                <select name="access" class="form-select form-select-sm" style="width:auto">
                                    <option value="open" @selected($file->access === 'open')>open</option>
                                    <option value="embargo" @selected($file->access === 'embargo')>embargo</option>
                                </select>
                                <input type="date" name="embargo_until" class="form-control form-control-sm" style="width:auto" value="{{ $file->embargo_until?->format('Y-m-d') }}">
                                <button class="btn btn-sm btn-outline-primary" type="submit" data-loading-text="Saving...">Save</button>
                            </form>
                            <form method="post" action="{{ route('dashboard.deposits.wizard.files.destroy', [$item->id, $file->id]) }}">
                                @csrf
                                @method('delete')
                                <button class="btn btn-sm btn-outline-danger" type="submit" data-loading-text="Deleting...">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">Belum ada file.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('dashboard.deposits.wizard.subjects', $item->id) }}" class="btn btn-outline-secondary">Back</a>
        <a href="{{ route('dashboard.deposits.wizard.review', $item->id) }}" class="btn btn-success">Continue to Review</a>
    </div>
@endsection
