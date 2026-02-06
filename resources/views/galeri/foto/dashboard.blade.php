@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="my-4">Dashboard Galeri Foto</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('dashboard.galeri.foto.create') }}" class="btn btn-primary mb-3">Tambah Foto</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($fotos as $index => $foto)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <img src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto" width="150">
                </td>
                <td>
                    <a href="{{ route('dashboard.galeri.foto.edit', $foto->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('dashboard.galeri.foto.destroy', $foto->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus foto ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
