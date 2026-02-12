@extends('layouts.dashboard')

@section('content')

<style>
    .card {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    .filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
        align-items: center;
    }

    .filter-bar select,
    .filter-bar button,
    .filter-bar a {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .btn-primary {
        background: #0d6efd;
        color: #fff;
        border: none;
    }

    .btn-secondary {
        background: #6c757d;
        color: #fff;
        border: none;
        text-decoration: none;
    }

    .btn-success {
        background: #198754;
        color: #fff;
        border: none;
        text-decoration: none;
        margin-left: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table thead {
        background: #f1f3f5;
    }

    table th, table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    table tbody tr:hover {
        background: #f8f9fa;
    }

    .action a {
        margin-right: 8px;
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
    }

    .action button {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
    }

    .empty {
        text-align: center;
        padding: 20px;
        color: #6c757d;
    }
</style>

<div class="card">
    <h2 style="margin-bottom:15px;">📄 Daftar Pidato</h2>

{{-- FILTER --}}
<form method="GET" class="filter-bar">
    <input
        type="number"
        name="tahun"
        placeholder="Ketik Tahun (contoh: 2024)"
        value="{{ request('tahun') }}"
        min="1900"
        max="{{ now()->year }}"
    >

    <select name="bulan">
        <option value="">Pilih Bulan</option>
        @foreach ([
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ] as $num => $nama)
            <option value="{{ $num }}" {{ request('bulan') == $num ? 'selected' : '' }}>
                {{ $nama }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn btn-primary">
        🔍 Search
    </button>

    <a href="{{ url()->current() }}" class="btn btn-secondary">
        🔄️ Reset
    </a>
</form>


    {{-- TABEL --}}
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal Upload</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pidatos as $p)
                <tr>
                    <td>{{ $p->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d F Y') }}</td>
                    <td class="action">
                        <a href="{{ asset('storage/' . $p->file_pidato) }}" target="_blank">
                            Download
                        </a>

                        @if(request()->routeIs('dashboard.*'))
                            <a href="{{ route('dashboard.pidato.edit', $p) }}">Edit</a>

                            <form action="{{ route('dashboard.pidato.destroy', $p) }}"
                                  method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus pidato?')">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">
                        Tidak ada pidato ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
