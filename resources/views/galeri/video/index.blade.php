@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="my-4">Galeri Video</h2>

    @if($videos->isEmpty())
        <p>Tidak ada video tersedia.</p>
    @else
        <div class="row">
            @foreach($videos as $video)
                <div class="col-md-4 mb-4">
                    <div class="card p-2">
                        <h5>{{ $video->judul }}</h5>

                        @if($video->file)
                            <video width="100%" controls>
                                <source src="{{ asset('storage/' . $video->file) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @elseif($video->youtube_id)
                            <iframe width="100%" height="200" src="https://www.youtube.com/embed/{{ $video->youtube_id }}" frameborder="0" allowfullscreen></iframe>
                        @else
                            <p>Tidak ada video tersedia</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
