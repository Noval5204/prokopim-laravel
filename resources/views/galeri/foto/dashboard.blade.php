@extends('layouts.dashboard')

@section('content')
    <div class="container">
        <h2>Dashboard Galeri Foto</h2>

        <a href="{{ route('dashboard.galeri.foto.create') }}" class="btn btn-primary mb-3">Tambah Foto</a>

        <table class="table table-bordered">
            @foreach($fotos as $foto)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $foto->gambar) }}" width="120">
                    </td>
                    <td>
                        <a href="{{ route('dashboard.galeri.foto.edit', $foto->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection