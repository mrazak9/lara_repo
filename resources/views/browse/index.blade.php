@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h1 class="h4 mb-1">{{ $title }}</h1>
    <a href="{{ route('home') }}" class="small text-decoration-none">Kembali ke Home</a>
</div>

<x-item-list :items="$items" />
@endsection
