@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="my-4">Dashboard Galeri Video</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('dashboard.galeri.video.create') }}" class="btn btn-primary mb-3">Tambah Video</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Konten</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($videos as $i => $video)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $video->judul }}</td>
                        <td>
                            @if($video->file)
                                <a href="{{ asset('storage/' . $video->file) }}" target="_blank">Lihat File</a>
                            @elseif($video->youtube_id)
                                <iframe width="220" height="140" src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                                    frameborder="0" allowfullscreen></iframe>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('dashboard.galeri.video.edit', $video->id) }}"
                                class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('dashboard.galeri.video.destroy', $video->id) }}" method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection