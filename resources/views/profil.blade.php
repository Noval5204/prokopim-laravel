@extends('layouts.app')

@section('title', 'Profil')

@section('content')

<div class="card">

    <div class="dropdown">
        <button class="dropdown-toggle" onclick="toggleProfil(event)">
            Profil ▾
        </button>

        <div class="dropdown-menu" id="profilMenu">
            <a href="{{ route('profil.gambaran') }}">Gambaran Umum Instansi</a>
            <a href="{{ route('profil.tugas') }}">Tugas & Fungsi</a>
            <a href="{{ route('profil.visi') }}">Visi & Misi</a>
            <a href="{{ route('profil.struktur') }}">Struktur Organisasi</a>
        </div>
    </div>

</div>

{{-- JS --}}
<script>
function toggleProfil(e) {
    e.stopPropagation(); // cegah langsung tertutup
    document.getElementById('profilMenu').classList.toggle('open');
}

// Tutup jika klik di luar dropdown
document.addEventListener('click', function () {
    document.getElementById('profilMenu').classList.remove('open');
});
</script>

@endsection
