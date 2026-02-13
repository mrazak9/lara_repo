@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 mb-2">Selamat Datang di Repository INABA</h1>
    <p class="text-muted mb-0">Pusat publikasi karya ilmiah institusi dengan akses metadata terbuka dan terstruktur.</p>
</div>

<div id="homeHeroSlider" class="carousel slide mb-4 shadow-sm rounded overflow-hidden" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#homeHeroSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#homeHeroSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#homeHeroSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('images/hero-slide-1.svg') }}" class="d-block w-100" alt="Hero repository 1">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/hero-slide-2.svg') }}" class="d-block w-100" alt="Hero repository 2">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('images/hero-slide-3.svg') }}" class="d-block w-100" alt="Hero repository 3">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeHeroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeHeroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

@php
    $unitSlug = \App\Models\Unit::query()->value('slug');
    $subjectSlug = \App\Models\Subject::query()->value('slug');
    $authorSlug = \App\Models\Person::query()->value('slug');
@endphp
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card info-card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h6 card-title mb-2">Latest Additions</h2>
                <p class="text-muted small mb-0">Lihat item terbaru yang ditambahkan ke repository minggu ini.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card info-card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h6 card-title mb-2">Search Repository</h2>
                <p class="text-muted small mb-0">Cari publikasi berdasarkan judul, abstrak, penulis, atau kata kunci.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card info-card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h6 card-title mb-2">Browse Repository</h2>
                <p class="text-muted small mb-0">Telusuri berdasarkan tahun, unit, author, dan subjek secara cepat.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card info-card h-100 shadow-sm">
            <div class="card-body">
                <h2 class="h6 card-title mb-2">About Repository</h2>
                <p class="text-muted small mb-0">Informasi repository, kebijakan akses, dan layanan metadata.</p>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('search.index') }}" class="btn btn-sm btn-primary">Cari Publikasi</a>
    <a href="{{ route('browse.year', now()->year) }}" class="btn btn-sm btn-outline-primary">Browse Tahun</a>
    <a href="{{ $unitSlug ? route('browse.unit', $unitSlug) : '#' }}" class="btn btn-sm btn-outline-primary {{ $unitSlug ? '' : 'disabled' }}">Browse Unit</a>
    <a href="{{ $authorSlug ? route('browse.author', $authorSlug) : '#' }}" class="btn btn-sm btn-outline-primary {{ $authorSlug ? '' : 'disabled' }}">Browse Author</a>
    <a href="{{ $subjectSlug ? route('browse.subject', $subjectSlug) : '#' }}" class="btn btn-sm btn-outline-primary {{ $subjectSlug ? '' : 'disabled' }}">Browse Subjek</a>
</div>

<section class="mt-4">
    <h2 class="h2 fw-normal mb-2" style="color:#0c2847;">Recently Added</h2>
    <hr class="mt-0 mb-4">

    @forelse ($items as $item)
        <article class="mb-3 pb-2 border-bottom border-light-subtle">
            <h3 class="h5 mb-1">
                <a href="{{ route('items.show', $item->slug) }}" class="text-decoration-none" style="color:#0d4a80;">
                    {{ $item->title }}
                </a>
            </h3>
            <div class="text-muted small mb-1">
                {{ $item->people->where('pivot.role', 'author')->pluck('name')->join(', ') ?: '-' }}
                @if ($item->issued_at)
                    ({{ $item->issued_at->format('Y') }})
                @endif
            </div>
            <p class="mb-0">
                {{ \Illuminate\Support\Str::limit((string) ($item->abstract ?: '-'), 220) }}
            </p>
        </article>
    @empty
        <p class="text-muted">Belum ada publikasi.</p>
    @endforelse

    <div class="mt-3">
        <a href="{{ route('search.index') }}" class="fs-5 text-decoration-none">View more</a>
    </div>

    <div class="mt-3">
        {{ $items->links() }}
    </div>
</section>
@endsection
