<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Beranda'); ?> | SETDA KABUPATEN SUMBAWA BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f4f6f9;
            color: #1f2937;
            line-height: 1.6;
        }

        /* HEADER */
        header {
            background: #fff;
            border-bottom: 4px solid #c62828;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease-in-out;
        }

        .header-container {
            max-width: 1200px;
            margin: auto;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease-in-out;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease-in-out;
        }

        .brand img {
            width: 48px;
            transition: all 0.3s ease-in-out;
        }

        .brand h1 {
            font-size: 15px;
            font-weight: 700;
            color: #0f2a44;
            transition: all 0.3s ease-in-out;
        }

        nav {
            display: flex;
            gap: 24px;
            align-items: center;
            transition: all 0.3s ease-in-out;
        }

        nav.nav-menu a,
        nav.nav-menu span {
            display: flex;
            /* 🔑 KUNCI */
            align-items: center;
            /* 🔑 ANTI NAIK-TURUN */
            height: 42px;
            /* 🔑 SAMAKAN TINGGI */
            padding: 0 6px;

            font-size: 15px;
            font-weight: 600;
            line-height: 1;
            color: #0f2a44;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease-in-out;
        }


        nav a:hover {
            color: #c62828;
        }

        /* Navbar link style */
        nav.nav-menu a,
        nav.nav-menu span {
            color: #0f2a44;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            padding: 4px 6px;
        }

        /* Garis bawah muncul saat hover */
        nav.nav-menu a::after,
        nav.nav-menu span::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            /* jarak garis dari teks */
            width: 0%;
            height: 2px;
            background-color: #c62828;
            /* warna garis */
            transition: 0.3s;
        }

        nav.nav-menu a:hover::after,
        nav.nav-menu span:hover::after {
            width: 100%;
            /* garis full panjang teks */
        }

        /* DROPDOWN */
        .dropdown {
            position: relative;
        }

        .dropdown-content {
            position: absolute;
            top: 130%;
            left: 0;
            background: #fff;
            min-width: 220px;
            border-radius: 10px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: .3s;
            overflow: hidden;
        }

        .dropdown-content a {
            display: block;
            padding: 12px 16px;
            color: #0f2a44;
        }

        .dropdown-content a:hover {
            background: #f5f7fb;
            color: #c62828;
        }

        .dropdown:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* MAIN */
        main {
            max-width: 1100px;
            margin: auto;
            padding: 40px 20px;
        }

        /* FOOTER */
        footer {
            background: #0f2a44;
            color: #fff;
            padding: 30px 20px;
            margin-top: 80px;
        }

        .footer-content {
            max-width: 1100px;
            margin: auto;
            text-align: center;
        }

        /* SLIDER */
        .slider-container {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .slider-wrapper {
            display: flex;
            transition: transform 0.8s ease-in-out;
        }

        .slider-wrapper img {
            flex: 0 0 33.333333%;
            height: 420px;
            /* ⬅️ KUNCI VERTIKAL TIDAK PIPIH */
            object-fit: cover;
            box-sizing: border-box;
            padding: 0 5px;
            /* ⬅️ JARAK DALAM, BUKAN GAP */
        }

        /* RESPONSIVE */
        @media(max-width:768px) {
            .header-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            nav {
                flex-wrap: wrap;
                gap: 14px;
            }

            .slide {
                flex-direction: column;
            }

            .slide img {
                width: 100%;
                margin-bottom: 6px;
            }
        }

        /* SHRINK HEADER */
        .shrink .header-container {
            padding: 8px 28px;
        }

        .shrink .brand img {
            width: 32px;
        }

        .shrink .brand h1 {
            font-size: 14px;
        }

        .shrink nav a,
        .shrink nav span {
            font-size: 13px;
        }


        nav.nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-left: 32px;
            /* ⬅️ geser halus ke kanan */
        }

        nav.nav-menu a,
        nav.nav-menu span {
            color: #0f2a44;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            padding: 4px 6px;
        }

        nav.nav-menu a:hover,
        nav.nav-menu span:hover {
            color: #c62828;
        }

        /* WRAPPER DROPDOWN */
        /* WRAPPER */
        .dropdown {
            position: relative;
        }

        /* KOTAK DROPDOWN */
        .dropdown-content {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: #fff;
            min-width: 220px;
            border-radius: 10px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease-in-out;
            z-index: 999;

            /* 🔑 INI KUNCINYA */
            display: flex;
            flex-direction: column;
            gap: 6px;
            /* ⬅️ SELA ANTAR SUBMENU */
            padding: 6px 0;
            /* biar atas–bawah nggak nempel */
        }

        /* ITEM SUBMENU */
        .dropdown-content a {
            display: block;
            padding: 10px 16px;
            text-align: center;
            white-space: nowrap;
            color: #0f2a44;
            font-size: 14px;
            border-radius: 6px;
        }

        /* HOVER */
        .dropdown-content a:hover {
            background: #f5f7fb;
            color: #c62828;
        }

        /* SHOW */
        .dropdown:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Responsive */
        @media(max-width:768px) {
            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }

            nav.nav-menu {
                flex-direction: column;
                gap: 5px;
                width: 100%;
            }

            .dropdown-content {
                position: relative;
                top: 0;
                left: 0;
                transform: translateY(0);
                box-shadow: none;
                border-radius: 0;
            }
        }

        .gov-footer {
            background-image: url("<?php echo e(asset('bupati/kantor.jpg')); ?>");
            background-repeat: no-repeat;
            background-position: center bottom;
            background-size: cover;
            color: #ffffff;
            position: relative;
        }

        .gov-footer::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(77, 77, 77, 0.88);
        }

        .gov-footer-container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: auto;
            padding: 28px 20px 22px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 28px;
        }

        .gov-footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .gov-footer-brand img {
            width: 50px;
            mix-blend-mode: multiply;
        }

        .gov-footer-info p {
            margin: 4px 0;
            font-size: 13px;
            opacity: 0.85;
        }

        .gov-footer-right {
            text-align: right;
        }

        .gov-btn {
            display: inline-block;
            background: #ffffff;
            color: #1f2f5f;
            padding: 8px 18px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            margin-bottom: 14px;
        }

        .gov-socials {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 10px;
        }

        .gov-socials a {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .gov-footer-bottom {
            background: rgba(0, 0, 0, 0.25);
            text-align: center;
            padding: 8px 20px;
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .gov-footer-container {
                grid-template-columns: 1fr;
                padding: 24px 16px 18px;
            }

            .gov-footer-right {
                text-align: left;
            }

            .gov-socials {
                justify-content: flex-start;
            }
        }

        /* ================= DESKTOP DEFAULT ================= */

        /* hamburger HILANG di desktop */
        .menu-toggle {
            display: none;
        }

        /* nav tampil normal */
        nav.nav-menu {
            display: flex;
            position: center;
            opacity: 1;
            transform: none;
            pointer-events: auto;
        }

        /* ======================================================
   MOBILE MODE (SMOOTH)
====================================================== */
        @media (max-width: 768px) {

            .header-container {
                padding: 12px 16px;
            }

            /* hamburger muncul */
            .menu-toggle {
                display: block;
                cursor: pointer;
            }

            /* NAV MOBILE */
            nav.nav-menu {
                display: flex;
                position: absolute;
                top: 100%;
                left: 0;
                width: 260px;
                background: #fff;
                flex-direction: column;
                box-shadow: 0 10px 24px rgba(0, 0, 0, .18);

                /* animasi */
                opacity: 0;
                transform: translateY(-10px);
                pointer-events: none;

                transition:
                    opacity .3s ease,
                    transform .3s ease;
            }

            nav.nav-menu.show {
                opacity: 9;
                transform: translateY(0);
                pointer-events: auto;
            }

            nav.nav-menu>a,
            nav.nav-menu>.dropdown>span {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 18px;
                font-size: 14px;
                border-bottom: 1px solid #eee;
            }

            nav.nav-menu a::after,
            nav.nav-menu span::after {
                display: none;
            }

            /* DROPDOWN MOBILE */
            .dropdown-content {
                position: absolute;
                top: 0;
                left: 100%;
                min-width: 220px;
                background: #f9f9f9;
                box-shadow: 4px 0 16px rgba(0, 0, 0, .15);

                opacity: 0;
                transform: translateX(-10px);
                pointer-events: none;

                transition:
                    opacity .25s ease,
                    transform .25s ease;
            }

            .dropdown.open>.dropdown-content {
                opacity: 1;
                transform: translateX(0);
                pointer-events: auto;
            }
        }

        /* ================= FINAL FIX DROPDOWN ALIGN ================= */

        nav.nav-menu>a,
        nav.nav-menu>.dropdown>span {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;

            height: 42px;
            line-height: 1;
            white-space: nowrap;
        }

        /* paksa isi span sejajar */
        .dropdown>span {
            display: flex;
            align-items: center;
        }

        /* icon / panah di kanan teks */
        .dropdown>span i,
        .dropdown>span svg,
        .dropdown>span .arrow {
            margin-left: 4px;
            font-size: 11px;
            line-height: 1;
            transform: translateY(1px);
        }
    </style>
</head>

<body>
<header>
    <div class="header-container">
        <div class="brand">
            <img src="<?php echo e(asset('img/logo-prokopim.png')); ?>" alt="Logo">
            <h1>BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN</h1>
        </div>

        <nav class="nav-menu">
            <a href="<?php echo e(route('home')); ?>">Beranda</a>

            <div class="dropdown">
                <span>Profil ▾</span>
                <div class="dropdown-content">
                    <a href="<?php echo e(route('profil.gambaran')); ?>">Gambaran Umum</a>
                    <a href="<?php echo e(route('profil.tugas')); ?>">Tugas & Fungsi</a>
                    <a href="<?php echo e(route('profil.visi')); ?>">Visi & Misi</a>
                    <a href="<?php echo e(route('profil.struktur')); ?>">Struktur Organisasi</a>
                </div>
            </div>

            <a href="<?php echo e(route('berita.index')); ?>">Berita</a>
            <a href="<?php echo e(route('pidato.index')); ?>">Pidato</a>

            <div class="dropdown">
                <span>Galeri ▾</span>
                <div class="dropdown-content">
                    <a href="<?php echo e(route('galeri.foto.index')); ?>">Galeri Foto</a>
                    <a href="<?php echo e(route('galeri.video.index')); ?>">Galeri Video</a>

                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->role === 'admin' || auth()->user()->role === 'operator'): ?>
                            <hr>
                            <a href="<?php echo e(route('dashboard.galeri.foto.create')); ?>">➕ Tambah Foto</a>
                            <a href="<?php echo e(route('dashboard.galeri.video.create')); ?>">➕ Tambah Video</a>
                            <a href="<?php echo e(route('dashboard.berita.create')); ?>">➕ Tambah Berita</a>
                            <a href="<?php echo e(route('dashboard.pidato.create')); ?>">➕ Tambah Pidato</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <a href="<?php echo e(route('layanan')); ?>">Layanan</a>
            <a href="<?php echo e(route('kontak')); ?>">Kontak</a>

            <?php if(auth()->guard()->check()): ?>
                <div class="dropdown">
                    <span><?php echo e(auth()->user()->name); ?> ▾</span>
                    <div class="dropdown-content">
                        <span style="padding:10px 16px;">Role: <?php echo e(auth()->user()->role); ?></span>
                        <hr>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" style="width:100%;border:none;background:none;padding:10px 16px;text-align:left;color:#c62828;font-weight:600;">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <footer class="gov-footer">
        <div class="gov-footer-container">

            <!-- LEFT -->
            <div class="gov-footer-left">
                <div class="gov-footer-brand">
                    <img src="<?php echo e(asset('img/logo-prokopim.png')); ?>" alt="Prokopim">
                    <div>
                        <h3>Bagian Protokol dan Komunikasi Pimpinan</h3>
                        <p>Sekretariat Daerah Pemerintah Kabupaten Sumbawa</p>
                    </div>
                </div>

                <div class="gov-footer-info">
                    <p>Sekretariat Daerah Kabupaten Sumbawa</p>
                    <p>Jl. Garuda No. 01, Sumbawa Besar, NTB</p>
                    <p>Telp: (0371) 21632 &nbsp;|&nbsp; Fax: (0371) 21932</p>
                    <p>Email: prokopim@sumbawakab.go.id</p>
                    <p>www.sumbawakab.go.id</p>
                </div>
            </div>

            <!-- KANAN -->
            <div class="gov-footer-right">
                <a href="#" class="gov-btn">
                    Informasi Publik →
                </a>

                <div class="gov-socials">
                    <a href="https://www.facebook.com/humasprotokol.sumbawa.9" target="_blank"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/prokopim_sumbawa?igsh=MWQ3a3dwdmRlb3ozcw==" target="_blank"><i
                            class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@prokopimsumbawa?is_from_webapp=1&sender_device=pc"
                        target="_blank"><i class="fab fa-tiktok"></i></a>
                    <a href="https://www.youtube.com/@ProkopimSumbawaOfficial" target="_blank"><i
                            class="fab fa-youtube"></i></a>
                </div>

                <div class="gov-footer-links">
                    <a href="#">Informasi Konsumen Publik</a>
                    <a href="#">Kebijakan Privasi</a>
                </div>
            </div>

        </div>

        <div class="gov-footer-bottom">
            © <?php echo e(date('Y')); ?> Bagian Protokol dan Komunikasi Pimpinan Kabupaten Sumbawa.
            All Rights Reserved.
        </div>
    </footer>

    <!-- Global Scripts -->
    <script>
        window.addEventListener('scroll', function () {
            const header = document.getElementById('header');
            if (header) {
                if (window.scrollY > 50) {
                    header.classList.add('shrink');
                } else {
                    header.classList.remove('shrink');
                }
            }
        });

        // Slider (jika ada)
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.querySelector('.slider-wrapper');
            const container = document.querySelector('.slider-container');

            if (!wrapper || !container) return;

            let index = 0;
            const slides = wrapper.children;
            const visibleSlides = 3;

            setInterval(() => {
                index++;

                if (index > slides.length - visibleSlides) {
                    index = 0;
                }

                const slideWidth = container.offsetWidth / visibleSlides;
                wrapper.style.transform = `translateX(-${index * slideWidth}px)`;
            }, 2500);
        });

        document.addEventListener('DOMContentLoaded', () => {

            const toggleBtn = document.querySelector('.menu-toggle');
            const navMenu = document.querySelector('.nav-menu');
            const dropdowns = document.querySelectorAll('.dropdown');

            /* =====================
               TOGGLE MENU MOBILE
            ====================== */
            toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                navMenu.classList.toggle('show');
            });

            /* =====================
               DROPDOWN CLICK (MOBILE)
            ====================== */
            dropdowns.forEach(dropdown => {
                const trigger = dropdown.querySelector('span');

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();

                    // tutup dropdown lain
                    dropdowns.forEach(d => {
                        if (d !== dropdown) d.classList.remove('open');
                    });

                    dropdown.classList.toggle('open');
                });
            });

            /* =====================
               KLIK DI LUAR = TUTUP
            ====================== */
            document.addEventListener('click', () => {
                navMenu.classList.remove('show');
                dropdowns.forEach(d => d.classList.remove('open'));
            });

            /* =====================
               CEGAH KLIK DI DALAM NAV
            ====================== */
            navMenu.addEventListener('click', (e) => {
                e.stopPropagation();
            });

        });
    </script>

    <!-- Scripts per halaman -->
    <?php echo $__env->yieldContent('scripts'); ?>

</body>

</html><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/layouts/app.blade.php ENDPATH**/ ?>