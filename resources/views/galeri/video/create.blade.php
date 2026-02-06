@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="my-4">Tambah Video</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dashboard.galeri.video.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Upload File (Bebas)</label>
                <input type="file" name="file" class="form-control">
                <small>Semua tipe file diperbolehkan (maks 100MB)</small>
            </div>

            <div class="mb-3">
                <label>YouTube ID (Opsional)</label>
                <input type="text" name="youtube_id" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('dashboard.galeri.video.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection