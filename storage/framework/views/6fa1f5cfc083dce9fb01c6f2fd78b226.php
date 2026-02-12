<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN SETDA KABUPATEN SUMBAWA</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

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
            position: relative;
            /* 🔑 kunci menu turun */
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

        /* ================= NAV DESKTOP ================= */
        nav.nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav.nav-menu a,
        nav.nav-menu span {
            color: #0f2a44;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
            position: relative;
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
        }

        .dropdown-content a {
            padding: 10px 16px;
            font-size: 14px;
            color: #0f2a44;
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
            gap: 5px;
            cursor: pointer;
            width: 40px;
            height: 40px;
        }

        .hamburger div {
            width: 26px;
            height: 3px;
            background: #0f2a44;
        }

        /* ================= MOBILE ================= */
        @media (max-width: 768px) {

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
                transition: max-height .35s ease;
                border-top: 1px solid rgba(198, 40, 40, .4);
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
    </style>
</head>

<body>

    <header>
        <div class="header-container">

            <div class="brand">
                <img src="<?php echo e(asset('img/logo-prokopim.png')); ?>">
                <h1>BAGIAN PROTOKOL DAN KOMUNIKASI PIMPINAN</h1>
            </div>

            <div class="hamburger" id="hamburger">
                <div></div>
                <div></div>
                <div></div>
            </div>

            <nav class="nav-menu" id="navMenu">
                <a href="<?php echo e(route('dashboard.home')); ?>">Beranda Dashboard</a>

                <div class="dropdown">
                    <span>Berita ▾</span>
                    <div class="dropdown-content">
                        <a href="<?php echo e(route('dashboard.berita.index')); ?>">Daftar Berita</a>
                        <a href="<?php echo e(route('dashboard.berita.create')); ?>">➕ Tambah Berita</a>
                    </div>
                </div>

                <div class="dropdown">
                    <span>Pidato ▾</span>
                    <div class="dropdown-content">
                        <a href="<?php echo e(route('dashboard.pidato.index')); ?>">Daftar Pidato</a>
                        <a href="<?php echo e(route('dashboard.pidato.create')); ?>">➕ Tambah Pidato</a>
                    </div>
                </div>

                <div class="dropdown">
                    <span>Galeri ▾</span>
                    <div class="dropdown-content">
                        <a href="<?php echo e(route('dashboard.galeri.foto.index')); ?>">Daftar Foto</a>
                        <a href="<?php echo e(route('dashboard.galeri.foto.create')); ?>">➕ Tambah Foto</a>
                        <a href="<?php echo e(route('dashboard.galeri.video.index')); ?>">Daftar Video</a>
                        <a href="<?php echo e(route('dashboard.galeri.video.create')); ?>">➕ Tambah Video</a>
                    </div>
                </div>

                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-sm btn-danger mt-2">Logout</button>
                </form>
            </nav>

        </div>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>

        
        <?php if(isset($berita)): ?>
            <section id="komentar" class="mt-5">
                <h2 class="mb-4">💬 Komentar</h2>

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>

                
                <form action="<?php echo e(route('berita.comment', $berita->id)); ?>" method="POST" class="mb-4">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama:</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="komentar" class="form-label">Komentar:</label>
                        <textarea name="komentar" id="komentar" rows="3" class="form-control" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                </form>

                
                <div class="list-group">
                    <?php $__empty_1 = true; $__currentLoopData = $berita->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item mb-2 shadow-sm rounded">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong><?php echo e($comment->nama); ?></strong>
                                <small class="text-muted"><?php echo e($comment->created_at->diffForHumans()); ?></small>
                            </div>
                            <p class="mb-0"><?php echo e($comment->komentar); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted">Belum ada komentar. Jadilah yang pertama!</p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <footer class="gov-footer">
        
        <!-- ... sama seperti sebelumnya ... -->
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('navMenu');

            hamburger.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });

            document.querySelectorAll('.dropdown > span').forEach(span => {
                span.addEventListener('click', function (e) {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        this.parentElement.classList.toggle('active');
                    }
                });
            });

        });
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>