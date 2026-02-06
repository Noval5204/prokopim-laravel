@extends('layouts.app')

@section('title','Gambaran Umum')

@section('content')
<div class="container mt-5">

    <!-- Judul Halaman -->
    <h2 class="mb-4 text-primary">Gambaran Umum Instansi</h2>

    <!-- Bagian Ulasan + Foto Kepala Bagian -->
    <div class="row align-items-center">
        <!-- Foto Kepala Bagian -->
        <div class="col-md-4 text-center mb-3 mb-md-0">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('struktur/kabag.png') }}" class="card-img-top rounded" alt="Kepala Bagian">
                <div class="card-body text-center">
                    <strong class="card-title mb-1">SYAHRUDDIN, S. Sos</strong>
                    <p class="card-text text-muted">Kepala Bagian PROKOPIM</p>
                </div>
            </div>
        </div>

        <!-- Teks Ulasan -->
        <div class="col-md-8">
            <p class="lead">
                PROKOPIM (Protokol dan Komunikasi Pimpinan) Sekda Kabupaten Sumbawa adalah instansi yang bertugas 
                membantu Sekretariat Daerah dalam menyelenggarakan protokol pemerintahan, komunikasi pimpinan, 
                dan dokumentasi kegiatan resmi. PROKOPIM menjadi penghubung antara pemerintah daerah dan masyarakat, 
                mendukung kelancaran tugas pimpinan dalam berbagai kegiatan resmi dan strategis, serta memastikan 
                setiap kegiatan pemerintah berjalan profesional dan tertata.
            </p>
        </div>
    </div>

</div>
@endsection
