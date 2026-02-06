@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="my-4">Galeri Foto</h2>

    @if($fotos->isEmpty())
        <p>Tidak ada foto tersedia.</p>
    @else
        <div class="row">
            @foreach($fotos as $foto)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="{{ asset('storage/' . $foto->gambar) }}" class="card-img-top" alt="Foto">
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
