@extends('layouts.dashboard')

@section('title', 'Daftar Berita')

@section('content')
    <div class="container my-4">
        <h2>📰 Daftar Berita</h2>

        <a href="{{ route('dashboard.berita.create') }}" class="btn btn-success mb-3">➕ Tambah Berita</a>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Ulasan</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($beritas as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->ulasan, 50) }}</td>
                        <td>
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="" width="80">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('dashboard.berita.edit', $item->id) }}" class="btn btn-sm btn-primary">✏️ Edit</a>

                            <form action="{{ route('dashboard.berita.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus berita ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada berita</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        {{ $beritas->links() }}
    </div>
@endsection