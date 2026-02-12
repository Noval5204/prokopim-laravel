@extends('layouts.dashboard')

@section('content')
    <div class="container">
        <h2 class="my-4">Edit Video</h2>

        <form action="{{ route('dashboard.galeri.video.update', $video->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $video->judul) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti File Video</label>
                <input type="file" name="file" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">YouTube ID</label>
                <input type="text" name="youtube_id" class="form-control"
                    value="{{ old('youtube_id', $video->youtube_id) }}">
            </div>

            @if($video->file)
                <div class="mb-3">
                    <label>Video Saat Ini:</label><br>
                    <video width="250" controls>
                        <source src="{{ $video->url }}">
                    </video>
                </div>
            @elseif($video->youtube_id)
                <div class="mb-3">
                    <label>Video Saat Ini:</label><br>
                    <iframe width="250" height="150" src="{{ $video->url }}" frameborder="0"></iframe>
                </div>
            @endif

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('dashboard.galeri.video.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
@endsection