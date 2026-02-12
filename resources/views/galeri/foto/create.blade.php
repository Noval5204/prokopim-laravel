@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h2 class="my-4">Tambah Foto Baru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.galeri.foto.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" id="gambar" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('dashboard.galeri.foto.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
