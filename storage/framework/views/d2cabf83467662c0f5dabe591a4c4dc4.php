

<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>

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

    
    <div class="slider-container">
        <div class="slider-wrapper" id="slider">
            <?php $__empty_1 = true; $__currentLoopData = $sliderGambar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <img src="<?php echo e(asset($img)); ?>" alt="Slider">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <img src="<?php echo e(asset('img/default-slider.jpg')); ?>" alt="Slider Default">
            <?php endif; ?>
        </div>
    </div>

    
    <section class="sambutan">
        <img src="<?php echo e(asset($sambutan['foto'] ?? 'img/default-user.png')); ?>" alt="Sambutan">

        <div>
            <h2><?php echo e($sambutan['judul'] ?? 'Sambutan Pimpinan'); ?></h2>
            <p>
                <?php echo e($sambutan['teks'] ?? 'Selamat datang di Website Resmi Bagian Protokol dan Komunikasi Pimpinan Setda Kabupaten Sumbawa.'); ?>

            </p>
        </div>
    </section>

    
    <section class="berita">
        <h2 class="berita-title">Berita Terbaru</h2>

        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">

                        <img src="<?php echo e(asset($berita->gambar)); ?>" class="card-img-top" style="height:200px; object-fit:cover;"
                            alt="<?php echo e($berita->judul); ?>">

                        <div class="card-body">
                            <h5 class="card-title">
                                <?php echo e($berita->judul); ?>

                            </h5>

                            <p class="card-text">
                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags($berita->isi), 100)); ?>

                            </p>

                            <a href="<?php echo e(route('berita.show', $berita->id)); ?>" class="btn btn-sm btn-danger">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p>Belum ada berita.</p>
            <?php endif; ?>
        </div>
    </section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/beranda.blade.php ENDPATH**/ ?>