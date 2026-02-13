@extends('layouts.app')

@section('title', 'Item Withdrawn')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Item Withdrawn</h1>
                    <p class="mb-2">
                        Item <strong>{{ $item->title }}</strong> telah ditarik dari publikasi.
                    </p>
                    <p class="text-muted mb-0">
                        Permalink tetap aktif sebagai tombstone page untuk menjaga stabilitas sitasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

