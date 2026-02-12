@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h1>{{ $berita->judul }}</h1>
    <p class="text-muted">{{ $berita->ulasan }}</p>

    @if($berita->gambar)
        <img src="{{ asset('storage/'.$berita->gambar) }}"
             class="img-fluid mb-3">
    @endif

    <div class="content">
        {!! $berita->isi !!}
    </div>
</div>
@endsection
