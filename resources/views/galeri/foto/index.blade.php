@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="my-4">Galeri Foto</h2>

        <div class="row">
            @foreach($fotos as $foto)
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('storage/' . $foto->gambar) }}" class="img-fluid rounded">
                </div>
            @endforeach
        </div>
    </div>
@endsection