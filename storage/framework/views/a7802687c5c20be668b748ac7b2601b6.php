<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Beranda'); ?> | BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN SETDA KABUPATEN SUMBAWA</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        /* ================= RESET ================= */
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

        /* ================= HEADER ================= */
        header {
            background: #fff;
            border-bottom: 4px solid #c62828;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1200px;
            margin: auto;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        /* ================= BRAND ================= */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 48px;
        }

        .brand h1 {
            font-size: 18px;
            font-weight: 700;
            color: #0f2a44;
        }

        /* ================= NAVBAR DESKTOP ================= */
        nav.nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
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

        /* garis bawah */
        nav.nav-menu a::after,
        nav.nav-menu span::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: #c62828;
            transition: .3s;
        }

        nav.nav-menu a:hover::after,
        nav.nav-menu span:hover::after {
            width: 100%;
        }

        /* ================= DROPDOWN DESKTOP ================= */
        .dropdown {
            position: relative;
        }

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
            transition: .3s;
            display: flex;
            flex-direction: column;
            padding: 6px 0;
            z-index: 999;
        }

        .dropdown-content a {
            padding: 10px 16px;
            font-size: 14px;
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

        /* ================= HAMBURGER ================= */
        .hamburger {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 2000;
        }

        .hamburger div {
            width: 26px;
            height: 3px;
            background: #0f2a44;
        }

        /* ================= MOBILE ================= */
        @media (max-width: 768px) {

            header {
                position: relative;
                /* 🔑 KUNCI UTAMA */
            }

            .hamburger {
                display: flex;
            }

            nav.nav-menu {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: #fff;
                flex-direction: column;
                max-height: 0;
                overflow: hidden;
                transition: max-height .3s ease;
                border-top: 1px solid rgba(220, 38, 38, .5);
                z-index: 1500;
            }

            nav.nav-menu.active {
                max-height: 1200px;
            }

            nav.nav-menu a,
            nav.nav-menu span {
                padding: 14px 0;
                text-align: center;
                border-bottom: 1px solid #eee;
                display: block;
            }

            /* dropdown mobile */
            .dropdown-content {
                position: static;
                max-height: 0;
                overflow: hidden;
                box-shadow: none;
                transform: none;
                opacity: 1;
                visibility: visible;
                transition: max-height .3s ease;
            }

            .dropdown.active .dropdown-content {
                max-height: 400px;
            }
        }

        /* ================= MAIN ================= */
        main {
            max-width: 1100px;
            margin: auto;
            padding: 40px 20px;
        }

        /* ================= FOOTER ================= */
        .gov-footer {
            background-image: url("<?php echo e(asset('bupati/kantor.jpg')); ?>");
            background-repeat: no-repeat;
            background-position: center bottom;
            background-size: cover;
            color: #fff;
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
            padding: 24px 20px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 20px;
        }

        .gov-footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .gov-footer-brand img {
            width: 40px;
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
            background: #fff;
            color: #1f2f5f;
            padding: 6px 14px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 12px;
            text-decoration: none;
            margin-bottom: 12px;
        }

        .gov-socials {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 10px;
        }

        .gov-socials a {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .gov-footer-bottom {
            background: rgba(0, 0, 0, 0.25);
            text-align: center;
            padding: 6px 20px;
            font-size: 12px;
        }

        @media (max-width:768px) {
            .gov-footer-container {
                grid-template-columns: 1fr;
                padding: 20px 16px 16px;
            }

            .gov-footer-right {
                text-align: left;
            }

            .gov-socials {
                justify-content: flex-start;
            }
        }
    </style>
</head>

<body>
    <header id="header">
        <div class="header-container">
            <div class="brand">
                <img src="<?php echo e(asset('img/logo-prokopim.png')); ?>" alt="Logo">
                <h1>BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN</h1>
            </div>

            <div class="hamburger" id="hamburger">
                <div></div>
                <div></div>
                <div></div>
            </div>

            <nav class="nav-menu" id="nav-menu">
                <a href="<?php echo e(route('beranda')); ?>">Beranda</a>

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

                <div class="dropdown">
                    <span>Pidato ▾</span>
                    <div class="dropdown-content">
                        <a href="<?php echo e(route('pidato.index')); ?>">📄 Daftar Pidato</a>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('dashboard.pidato.create')); ?>">➕ Tambah Pidato</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dropdown">
                    <span>Galeri ▾</span>
                    <div class="dropdown-content">
                        <a href="<?php echo e(route('galeri.foto.index')); ?>">📸 Galeri Foto</a>
                        <a href="<?php echo e(route('galeri.video.index')); ?>">🎬 Galeri Video</a>
                        <?php if(auth()->guard()->check()): ?>
                            <hr>
                            <a href="<?php echo e(route('dashboard.galeri.index')); ?>">➕ Tambah Foto / Video</a>
                        <?php endif; ?>
                    </div>
                </div>

                <a href="<?php echo e(route('layanan')); ?>">Layanan</a>
                <a href="<?php echo e(route('kontak')); ?>">Kontak</a>

                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                <?php else: ?>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-link"
                            style="padding:0; border:none; background:none; color:#0f2a44; font-weight:600; cursor:pointer;">
                            Logout
                        </button>
                    </form>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="gov-footer">
        <div class="gov-footer-container">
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

            <div class="gov-footer-right">
                <a href="https://ppid.go.id/" class="gov-btn" target="_blank" rel="noopener">
                    Informasi Publik →
                </a>

                <div class="gov-socials">
                    <a href=https://www.facebook.com/humasprotokol.sumbawa.9/directory_contact_info" target="_blank" rel="noopener">
                        <i class="fab fa-facebook-f"></i>
                    </a>

                    <a href="https://www.instagram.com/prokopim_sumbawa?igsh=MWQ3a3dwdmRlb3ozcw==" target="_blank"
                        rel="noopener">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="https://www.tiktok.com/@prokopimsumbawa?is_from_webapp=1&sender_device=pc" target="_blank"
                        rel="noopener">
                        <i class="fab fa-tiktok"></i>
                    </a>

                    <a href="https://www.youtube.com/@ProkopimSumbawaOfficial" target="_blank" rel="noopener">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

        </div>
        <div class="gov-footer-bottom">
            © <?php echo e(date('Y')); ?> Bagian Protokol dan Komunikasi Pimpinan Kabupaten Sumbawa. All Rights Reserved.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const header = document.getElementById('header');
            const brand = document.querySelector('.brand');
            const logo = document.querySelector('.brand img');
            const title = document.querySelector('.brand h1');

            if (!header || !brand || !logo || !title) return;

            /* kasih transisi HALUS */
            header.style.transition = 'all 0.35s ease';
            logo.style.transition = 'all 0.35s ease';
            title.style.transition = 'all 0.35s ease';

            window.addEventListener('scroll', function () {
                if (window.scrollY > 60) {
                    header.classList.add('shrink');

                    logo.style.width = '36px';
                    title.style.fontSize = '14px';
                    title.style.lineHeight = '1.2';
                } else {
                    header.classList.remove('shrink');

                    logo.style.width = '48px';
                    title.style.fontSize = '18px';
                    title.style.lineHeight = '1.4';
                }
            });
        });

        // Slider
        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.querySelector('.slider-wrapper');
            const slides = wrapper?.children;
            if (!wrapper || !slides.length) return;

            const visibleSlides = window.innerWidth <= 768 ? 1 : 3;
            if (slides.length <= visibleSlides) return;

            let index = 0;

            const getSlideWidth = () => {
                const style = window.getComputedStyle(slides[0]);
                const marginRight = parseFloat(style.marginRight);
                return slides[0].offsetWidth + marginRight;
            }

            setInterval(() => {
                index++;
                if (index > slides.length - visibleSlides) index = 0;
                wrapper.style.transform = `translateX(-${index * getSlideWidth()}px)`;
            }, 2500);
        });
        document.addEventListener('DOMContentLoaded', function () {
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('navMenu');

            if (!hamburger || !navMenu) return;

            /* ================= TOGGLE MENU ================= */
            hamburger.addEventListener('click', function () {
                navMenu.classList.toggle('active');
            });

            /* ================= DROPDOWN MOBILE ================= */
            document.querySelectorAll('.dropdown > span').forEach(span => {
                span.addEventListener('click', function (e) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('active');
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('nav-menu');

            if (!hamburger || !navMenu) return;

            /* TOGGLE HAMBURGER */
            hamburger.addEventListener('click', function () {
                navMenu.classList.toggle('active');
            });

            /* DROPDOWN MOBILE */
            document.querySelectorAll('.dropdown > span').forEach(span => {
                span.addEventListener('click', function (e) {
                    if (window.innerWidth > 768) return;
                    e.preventDefault();
                    this.parentElement.classList.toggle('active');
                });
            });
        });
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/layouts/app.blade.php ENDPATH**/ ?>