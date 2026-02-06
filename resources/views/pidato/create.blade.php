@extends('layouts.app')
@section('title', 'Tambah Pidato')

@section('content')
    <div
        style="max-width:600px;margin:30px auto;padding:25px;background:#f9fafb;border-radius:15px;box-shadow:0 8px 25px rgba(0,0,0,0.1);">

        <h2 style="color:#1e40af;margin-bottom:20px;">Tambah Pidato</h2>

        @if(session('success'))
            <div style="background:#dcfce7;padding:12px;border-radius:10px;margin-bottom:15px;color:#166534;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pidato.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:15px;">
                <label>Judul Pidato</label>
                <input type="text" name="judul" required
                    style="width:100%;padding:10px;border-radius:8px;border:1px solid #cbd5e1;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Tanggal Pidato</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                    style="width:100%;padding:10px;border-radius:8px;border:1px solid #cbd5e1;">
            </div>

            <div style="margin-bottom:15px;">
                <label>File Pidato (.doc, .docx, .pdf)</label>
                <input type="file" name="file_pidato" accept=".doc,.docx,.pdf" required>
            </div>

            <button type="submit"
                style="padding:10px 20px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer;">Upload</button>
            <a href="{{ route('pidato.index') }}" style="margin-left:10px;color:#475569;text-decoration:none;">← Kembali</a>
        </form>

    </div>
@endsection