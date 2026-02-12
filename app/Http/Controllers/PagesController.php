<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class PagesController extends Controller
{
    public function beranda()
    {
        $sliderGambar = [
            'slide/slide1.jpg',
            'slide/slide2.jpg',
            'slide/slide3.jpg',
        ];

        $sambutan = [
            'foto' => 'images/kabag.jpg',
            'judul' => 'Sambutan Kepala Bagian',
            'teks' => 'Selamat Datang di Website Resmi Bagian Protokol dan Komunikasi Pimpinan.'
        ];

        $beritas = Berita::withCount(['likes', 'comments'])
            ->latest()
            ->take(5)
            ->get();

        return view('beranda', compact(
            'sliderGambar',
            'sambutan',
            'beritas'
        ));
    }

    // ================= PROFIL =================
    public function gambaranUmum()
    {
        return view('profil.gambaran-umum');
    }

    public function tugasFungsi()
    {
        return view('profil.tugas-fungsi');
    }

    public function visiMisi()
    {
        return view('profil.visi-misi');
    }

    public function struktur()
    {
        return view('profil.struktur');
    }

    // ================= LAINNYA =================
    public function layanan()
    {
        return view('layanan');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
