@extends('layouts.dashboard')

@section('content')
    <div class="container">
        <h2 class="my-4">Dashboard Galeri Video</h2>

        <a href="{{ route('dashboard.galeri.video.create') }}" class="btn btn-primary mb-3">
            ➕ Tambah Video
        </a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul</th>
                    <th width="200">Preview</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($videos as $i => $video)
                    <tr>
                        <td>{{ $videos->firstItem() + $i }}</td>
                        <td>{{ $video->judul }}</td>
                        <td>
                            @if($video->file)
                                <video width="180" height="100" controls>
                                    <source src="{{ $video->url }}">
                                </video>
                            @elseif($video->youtube_id)
                                <iframe width="180" height="100" src="{{ $video->url }}" frameborder="0"></iframe>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('dashboard.galeri.video.edit', $video->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('dashboard.galeri.video.destroy', $video->id) }}" method="POST"
                                style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada video.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $videos->links() }}
        </div>
    </div>
@endsection