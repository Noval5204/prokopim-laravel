<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class HomeController extends Controller
{
    public function index()
    {
        $beritas = Berita::withCount(['likes', 'comments'])
            ->latest()
            ->take(9)
            ->get();


        $sambutan = [
            'foto' => 'images/kabag.jpg',
            'judul' => 'Sambutan Kepala Bagian',
            'teks' => 'Selamat Datang di Website Resmi Bagian Protokol dan Komunikasi Pimpinan.'
        ];

        $sliderGambar = [
            'slide/slide1.jpg',
            'slide/slide2.jpg',
            'slide/slide3.jpg',
            'slide/slide4.jpg',
            'slide/slide5.jpg',
            'slide/slide6.jpg',
            'slide/slide7.jpg',
            'slide/slide8.jpg',
            'slide/slide9.jpg',
        ];

        return view('beranda', compact(
            'beritas',
            'sambutan',
            'sliderGambar'
        ));
    }
}
