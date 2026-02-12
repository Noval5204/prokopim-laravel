@extends('layouts.dashboard')
@section('title', 'Edit Pidato')

@section('content')
    <div
        style="max-width:600px;margin:30px auto;padding:25px;background:#f9fafb;border-radius:15px;box-shadow:0 8px 25px rgba(0,0,0,0.1);">

        <h2 style="color:#1e40af;margin-bottom:20px;">Edit Pidato</h2>

        @if(session('success'))
            <div style="background:#dcfce7;padding:12px;border-radius:10px;margin-bottom:15px;color:#166534;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pidato.update', $pidato->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom:15px;">
                <label>Judul Pidato</label>
                <input type="text" name="judul" value="{{ old('judul', $pidato->judul) }}" required
                    style="width:100%;padding:10px;border-radius:8px;border:1px solid #cbd5e1;">
            </div>

            <div style="margin-bottom:15px;">
                <label>Tanggal Pidato</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $pidato->tanggal->format('Y-m-d')) }}" required
                    style="width:100%;padding:10px;border-radius:8px;border:1px solid #cbd5e1;">
            </div>

            <div style="margin-bottom:15px;">
                <label>File Pidato Saat Ini</label><br>
                <a href="{{ asset('storage/' . $pidato->file_pidato) }}" target="_blank" style="color:#2563eb;">📄
                    {{ basename($pidato->file_pidato) }}</a>
            </div>

            <div style="margin-bottom:15px;">
                <label>Ganti File Pidato (.doc, .docx, .pdf)</label>
                <input type="file" name="file_pidato" accept=".doc,.docx,.pdf">
                <small style="color:#64748b;">Biarkan kosong jika tidak ingin mengganti file.</small>
            </div>

            <button type="submit"
                style="padding:10px 20px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer;">Simpan
                Perubahan</button>
            <a href="{{ route('pidato.index') }}" style="margin-left:10px;color:#475569;text-decoration:none;">← Kembali</a>
        </form>

    </div>
@endsection