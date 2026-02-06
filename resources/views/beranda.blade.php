@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

    <style>
        /* ========== SLIDER ========== */
        .slider-container {
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 40px;
        }

        .slider-wrapper {
            display: flex;
            transition: transform 0.8s ease-in-out;
        }

        .slider-wrapper img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            flex-shrink: 0;
        }

        /* ========== SAMBUTAN ========== */
        .sambutan {
            display: flex;
            gap: 24px;
            align-items: center;
            margin-bottom: 60px;
        }

        .sambutan img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 50%;
        }

        .sambutan h2 {
            margin-bottom: 10px;
            font-size: 22px;
            font-weight: bold;
        }

        .sambutan p {
            text-align: justify;
        }

        /* ========== BERITA ========== */
        .berita-title {
            margin-bottom: 24px;
            font-size: 22px;
            font-weight: bold;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .slider-wrapper img {
                height: 220px;
            }

            .sambutan {
                flex-direction: column;
                text-align: center;
            }

            .sambutan img {
                width: 140px;
                height: 140px;
            }
        }
    </style>

    {{-- ================= SLIDER ================= --}}
    <div class="slider-container">
        <div class="slider-wrapper" id="slider">
            @forelse($sliderGambar as $img)
                <img src="{{ asset($img) }}" alt="Slider">
            @empty
                <img src="{{ asset('img/default-slider.jpg') }}" alt="Slider Default">
            @endforelse
        </div>
    </div>

    {{-- ================= SAMBUTAN ================= --}}
    <section class="sambutan">
        <img src="{{ asset($sambutan['foto'] ?? 'img/default-user.png') }}" alt="Sambutan">

        <div>
            <h2>{{ $sambutan['judul'] ?? 'Sambutan Pimpinan' }}</h2>
            <p>
                {{ $sambutan['teks'] ?? 'Selamat datang di Website Resmi Bagian Protokol dan Komunikasi Pimpinan Setda Kabupaten Sumbawa.' }}
            </p>
        </div>
    </section>

    {{-- ================= BERITA TERBARU ================= --}}
    <section class="berita">
        <h2 class="berita-title">Berita Terbaru</h2>

        <div class="row g-4">
            @forelse($beritas as $berita)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">

                        <img src="{{ asset($berita->gambar) }}" class="card-img-top" style="height:200px; object-fit:cover;"
                            alt="{{ $berita->judul }}">

                        <div class="card-body">
                            <h5 class="card-title">
                                {{ $berita->judul }}
                            </h5>

                            <p class="card-text">
                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 100) }}
                            </p>

                            <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-sm btn-danger">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada berita.</p>
            @endforelse
        </div>
    </section>

@endsection