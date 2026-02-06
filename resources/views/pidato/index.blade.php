@extends('layouts.app')
@section('title', 'Pidato Pimpinan Daerah')

@section('content')
    <div style="max-width:800px;margin:40px auto;">

        <h2 style="color:#1e40af;margin-bottom:20px;">Pidato Pimpinan Daerah</h2>

        {{-- Filter Tahun & Bulan --}}
        <form method="GET" action="{{ route('pidato.index') }}"
            style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
            <select name="tahun" onchange="this.form.submit()"
                style="padding:8px;border-radius:8px;border:1px solid #cbd5e1;">
                <option value="">Pilih Tahun</option>
                @for($t = 2025; $t <= 2030; $t++)
                    <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endfor
            </select>

            <select name="bulan" onchange="this.form.submit()"
                style="padding:8px;border-radius:8px;border:1px solid #cbd5e1;">
                <option value="">Pilih Bulan</option>
                @php
                    $bulan = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember'
                    ];
                @endphp
                @foreach($bulan as $key => $nama)
                    <option value="{{ $key }}" {{ request('bulan') == $key ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>
        </form>

        {{-- List Pidato --}}
        @if($pidatos->count())
            @foreach($pidatos as $p)
                <div
                    style="background:#f9fafb;padding:15px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.1);margin-bottom:15px;">
                    <h4 style="margin:0;color:#1e3a8a;">{{ $p->judul }}</h4>
                    <small style="color:#64748b;">{{ \Carbon\Carbon::parse($p->tanggal)->format('d F Y') }}</small>
                    <div style="margin-top:8px;">
                        <a href="{{ asset('storage/' . $p->file_pidato) }}" target="_blank"
                            style="color:#2563eb;text-decoration:none;">📄 Download / Baca</a>
                        <a href="{{ route('pidato.edit', $p->id) }}" style="margin-left:10px;color:#16a34a;">✏️ Edit</a>
                        <form action="{{ route('pidato.destroy', $p->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus pidato ini?');"
                                style="background:none;border:none;color:red;cursor:pointer;margin-left:5px;">🗑️ Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <p>Belum ada pidato untuk filter yang dipilih.</p>
        @endif

    </div>
@endsection