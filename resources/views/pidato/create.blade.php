@extends('layouts.dashboard')

@section('title', 'Tambah Pidato')

@section('content')

    <div style="
        display:flex;
        justify-content:center;
        margin-top:30px;
    ">

        <div style="
            width:100%;
            max-width:700px;
            background:#ffffff;
            padding:32px;
            border-radius:16px;
            box-shadow:0 12px 34px rgba(0,0,0,.10);
        ">

            <h2 style="
                font-size:22px;
                font-weight:700;
                margin-bottom:6px;
                color:#0f2a44;
            ">
                Tambah Pidato
            </h2>

            <p style="margin-bottom:26px;color:#64748b;font-size:14px;">
                Unggah dokumen pidato resmi
            </p>

            @if ($errors->any())
                <div style="
                        background:#fee2e2;
                        color:#991b1b;
                        padding:12px 16px;
                        border-radius:10px;
                        margin-bottom:22px;
                    ">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('dashboard.pidato.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- JUDUL --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-weight:600;">
                        Judul Pidato
                    </label>
                    <input type="text" name="judul" required style="
                            width:100%;
                            padding:12px 14px;
                            border-radius:10px;
                            border:1px solid #cbd5e1;
                            margin-top:6px;
                        ">
                </div>

                {{-- TANGGAL --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-weight:600;">
                        Tanggal Pidato
                    </label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required style="
                            width:100%;
                            padding:12px 14px;
                            border-radius:10px;
                            border:1px solid #cbd5e1;
                            margin-top:6px;
                           ">
                </div>

                {{-- FILE --}}
                <div style="margin-bottom:26px;">
                    <label style="display:block;font-weight:600;">
                        File Pidato
                    </label>
                    <input type="file" name="file_pidato" required style="
                            width:100%;
                            padding:10px;
                            border-radius:10px;
                            border:1px dashed #94a3b8;
                            margin-top:6px;
                            background:#f8fafc;
                        ">
                </div>

                {{-- BUTTON --}}
                <button type="submit" style="
                        background:#0f2a44;
                        color:#ffffff;
                        border:none;
                        padding:10px 28px;
                        border-radius:999px;
                        font-weight:600;
                        cursor:pointer;
                    ">
                    💾 Simpan
                </button>

            </form>

        </div>
    </div>

@endsection