@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h1 class="h4 mb-1">Search Repository</h1>
    <p class="text-muted mb-0">Cari berdasarkan judul, abstrak, dan keyword dengan filter metadata.</p>
</div>

<form method="GET" action="{{ route('search.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label">Query</label>
            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="contoh: machine learning">
        </div>
        <div class="col-md-2">
            <label class="form-label">Year</label>
            <input type="number" name="year" value="{{ $filters['year'] }}" class="form-control" placeholder="2026">
        </div>
        <div class="col-md-2">
            <label class="form-label">Unit Slug</label>
            <input type="text" name="unit" value="{{ $filters['unit'] }}" class="form-control" placeholder="teknik-informatika">
        </div>
        <div class="col-md-2">
            <label class="form-label">Subject Slug</label>
            <input type="text" name="subject" value="{{ $filters['subject'] }}" class="form-control" placeholder="data-mining">
        </div>
        <div class="col-md-2">
            <label class="form-label">Author Slug</label>
            <input type="text" name="author" value="{{ $filters['author'] }}" class="form-control" placeholder="penulis-1">
        </div>
    </div>
    <div class="mt-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('search.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="row g-3">
    <div class="col-lg-8">
        <h2 class="h5">Search Result</h2>
        <x-item-list :items="$items" />
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Facet: Year</div>
            <ul class="list-group list-group-flush">
                @forelse ($facets['years'] as $facet)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('search.index', array_merge(request()->query(), ['year' => (int) $facet->year_key])) }}" class="text-decoration-none">
                            {{ (int) $facet->year_key }}
                        </a>
                        <span class="badge text-bg-secondary">{{ $facet->total }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada data</li>
                @endforelse
            </ul>
        </div>

        <div class="card mb-3">
            <div class="card-header">Facet: Unit</div>
            <ul class="list-group list-group-flush">
                @forelse ($facets['units'] as $facet)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('search.index', array_merge(request()->query(), ['unit' => $facet->slug])) }}" class="text-decoration-none">
                            {{ $facet->name }}
                        </a>
                        <span class="badge text-bg-secondary">{{ $facet->total }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada data</li>
                @endforelse
            </ul>
        </div>

        <div class="card mb-3">
            <div class="card-header">Facet: Subject</div>
            <ul class="list-group list-group-flush">
                @forelse ($facets['subjects'] as $facet)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('search.index', array_merge(request()->query(), ['subject' => $facet->slug])) }}" class="text-decoration-none">
                            {{ $facet->term }}
                        </a>
                        <span class="badge text-bg-secondary">{{ $facet->total }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada data</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <div class="card-header">Facet: Author</div>
            <ul class="list-group list-group-flush">
                @forelse ($facets['authors'] as $facet)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('search.index', array_merge(request()->query(), ['author' => $facet->slug])) }}" class="text-decoration-none">
                            {{ $facet->name }}
                        </a>
                        <span class="badge text-bg-secondary">{{ $facet->total }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Tidak ada data</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

