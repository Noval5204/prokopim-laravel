@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Foto</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('dashboard.galeri.foto.update', $foto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" id="gambar">
            @if($foto->gambar)
                <p>Gambar saat ini:</p>
                <img src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto" width="200">
            @endif
            @error('gambar')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Foto</button>
        <a href="{{ route('dashboard.galeri.foto.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
