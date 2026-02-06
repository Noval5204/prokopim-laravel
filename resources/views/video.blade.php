@extends('layouts.app')

@section('title','Galeri Video')

@section('content')
<h2>Galeri Video</h2>

<div class="video-grid">
@foreach($videos as $video)
    <div class="video-card">
        <h4>{{ $video->judul }}</h4>

        @if($video->youtube_id)
            <iframe src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                    frameborder="0" allowfullscreen></iframe>
        @elseif($video->file)
            <video controls>
                <source src="{{ asset('storage/videos/'.$video->file) }}">
            </video>
        @endif
    </div>
@endforeach
</div>
@endsection
