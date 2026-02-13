@extends('layouts.app')

@section('content')
<div class="alert alert-warning">
    <h1 class="h5 mb-2">File Masih Embargo</h1>
    <p class="mb-2">File untuk item <strong>{{ $item->title }}</strong> belum dapat diunduh.</p>
    <p class="mb-0">Tanggal rilis: <strong>{{ optional($file->embargo_until)->format('d M Y') ?? '-' }}</strong></p>
</div>

<a href="{{ route('items.show', $item->slug) }}" class="btn btn-outline-secondary btn-sm">Kembali ke Detail Item</a>
@endsection
