@extends('layouts.dashboard')

@section('content')
    <div class="container">
        <h2 class="my-4">Tambah Video</h2>

        <form action="{{ route('dashboard.galeri.video.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- JUDUL --}}
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>

            {{-- DESKRIPSI --}}
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"
                    placeholder="Masukkan keterangan video...">{{ old('deskripsi') }}</textarea>
            </div>

            {{-- UPLOAD FILE --}}
            <div class="mb-3">
                <label class="form-label">Upload File Video (MP4, MOV, AVI)</label>
                <input type="file" name="file" class="form-control">
            </div>

            {{-- YOUTUBE --}}
            <div class="mb-3">
                <label class="form-label">YouTube ID</label>
                <input type="text" name="youtube_id" class="form-control" placeholder="Contoh: dQw4w9WgXcQ"
                    value="{{ old('youtube_id') }}">

                <small class="text-muted">
                    Isi salah satu: Upload File atau YouTube ID
                </small>
            </div>

            {{-- ERROR --}}
            @error('file')
                <div class="text-danger mb-2">
                    {{ $message }}
                </div>
            @enderror

            {{-- BUTTON --}}
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('dashboard.galeri.video.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
@endsection