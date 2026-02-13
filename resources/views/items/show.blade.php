@extends('layouts.app')

@section('title', $item->title . ' | Repository Inaba')

@section('head')
@php
    $authors = $item->people->where('pivot.role', 'author')->pluck('name')->values();
    $openFile = $item->files->first(function ($file) {
        return $file->access === 'open' && (! $file->embargo_until || now()->gte($file->embargo_until));
    });
    $canonicalUrl = route('items.show', $item->slug);
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'ScholarlyArticle',
        'headline' => $item->title,
        'name' => $item->title,
        'author' => $authors->map(fn ($name) => ['@type' => 'Person', 'name' => $name])->all(),
        'datePublished' => optional($item->issued_at)->format('Y-m-d'),
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('app.name', 'Repository Inaba'),
        ],
        'keywords' => $item->subjects->pluck('term')->values()->all(),
        'inLanguage' => $item->language ?? 'id',
        'url' => $canonicalUrl,
    ];
    if ($openFile) {
        $jsonLd['encoding'] = [
            '@type' => 'MediaObject',
            'contentUrl' => route('items.download', [$item->slug, $openFile->id]),
            'encodingFormat' => $openFile->mime ?: 'application/pdf',
        ];
    }
@endphp
<link rel="canonical" href="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $item->title }}">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit((string) ($item->abstract ?? ''), 180) }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:type" content="article">
<meta name="citation_title" content="{{ $item->title }}">
@foreach ($authors as $authorName)
<meta name="citation_author" content="{{ $authorName }}">
@endforeach
@if ($item->issued_at)
<meta name="citation_publication_date" content="{{ $item->issued_at->format('Y/m/d') }}">
@endif
@if ($openFile)
<meta name="citation_pdf_url" content="{{ route('items.download', [$item->slug, $openFile->id]) }}">
@endif
@if (! empty($item->abstract))
<meta name="citation_abstract" content="{{ $item->abstract }}">
@endif
@if (! empty($item->language))
<meta name="citation_language" content="{{ $item->language }}">
@endif
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
<div class="mb-4">
    <a href="{{ url()->previous() }}" class="small text-decoration-none">Kembali</a>
    <h1 class="h4 mt-2 mb-2">{{ $item->title }}</h1>
    <p class="text-muted mb-1">{{ optional($item->issued_at)->format('d M Y') ?? '-' }} | {{ strtoupper($item->language ?? '-') }}</p>
    <p class="mb-0">{{ $item->abstract ?: '-' }}</p>
    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('items.export.ris', $item->slug) }}" class="btn btn-sm btn-outline-primary">Export RIS</a>
        <a href="{{ route('items.export.bibtex', $item->slug) }}" class="btn btn-sm btn-outline-secondary">Export BibTeX</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Metadata</div>
            <div class="card-body">
                <p class="mb-2"><strong>Slug:</strong> {{ $item->slug }}</p>
                <p class="mb-2"><strong>Unit:</strong> {{ $item->unit?->name ?? '-' }}</p>
                <p class="mb-2"><strong>Authors:</strong> {{ $item->people->where('pivot.role', 'author')->pluck('name')->join(', ') ?: '-' }}</p>
                <p class="mb-0"><strong>Subjects:</strong> {{ $item->subjects->pluck('term')->join(', ') ?: '-' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">File</div>
            <div class="card-body">
                @forelse ($item->files as $file)
                    <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                        <div>
                            <div class="fw-semibold">{{ $file->label ?? 'file' }}</div>
                            <small class="text-muted">{{ $file->mime ?? '-' }} | {{ number_format($file->size / 1024, 0) }} KB</small>
                            @if ($file->access === 'embargo')
                                <div class="small text-warning">Embargo sampai {{ optional($file->embargo_until)->format('d M Y') ?? '-' }}</div>
                            @endif
                        </div>
                        <a class="btn btn-sm btn-primary" href="{{ route('items.download', [$item->slug, $file->id]) }}">Download</a>
                    </div>
                @empty
                    <div class="alert alert-secondary mb-0">Belum ada file pada item ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
