@extends('layouts.dashboard')

@section('title', 'Berita')

@section('content')
    <div class="container my-4">
        <h4 class="fw-semibold mb-3">Berita</h4>

        <div class="row g-4">
            @forelse($beritas as $item)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->judul }}</h5>
                            <p class="card-text text-muted">{{ $item->created_at->format('d M Y') }}</p>
                            <a href="{{ route('berita.show', $item->id) }}" class="btn btn-primary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    Belum ada berita tersedia
                </div>
            @endforelse
        </div>
    </div>
@endsection