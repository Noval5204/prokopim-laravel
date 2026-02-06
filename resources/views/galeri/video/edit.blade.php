@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Video</h2>

        <form action="{{ route('dashboard.galeri.video.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" value="{{ old('judul', $video->judul) }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Ganti File</label>
                <input type="file" name="file" class="form-control">
                @if($video->file)
                    <p class="mt-2">
                        File saat ini:
                        <a href="{{ asset('storage/' . $video->file) }}" target="_blank">
                            Lihat
                        </a>
                    </p>
                @endif
            </div>

            <div class="mb-3">
                <label>YouTube ID</label>
                <input type="text" name="youtube_id" value="{{ old('youtube_id', $video->youtube_id) }}"
                    class="form-control">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('dashboard.galeri.video.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection