@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="my-4">Dashboard Galeri</h2>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card text-center p-4">
                <h3>Galeri Foto</h3>
                <p>Kelola semua foto di sini</p>
                <a href="{{ route('dashboard.galeri.foto.index') }}" class="btn btn-primary">Masuk</a>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4">
                <h3>Galeri Video</h3>
                <p>Kelola semua video di sini</p>
                <a href="{{ route('dashboard.galeri.video.index') }}" class="btn btn-primary">Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
