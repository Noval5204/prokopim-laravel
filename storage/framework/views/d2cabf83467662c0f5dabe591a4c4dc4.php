

<?php
    use Illuminate\Support\Str;
?>

<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>

    
    <section class="slider-section mb-5">
        <div class="slider-container">
            <div class="slider-track" id="sliderTrack">
                <?php $__currentLoopData = $sliderGambar ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="slide-item">
                        <img src="<?php echo e(asset($img)); ?>" alt="Slider">
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="container d-flex flex-wrap align-items-center gap-4 mb-5">
        <?php if(!empty($sambutan['foto'])): ?>
            <img src="<?php echo e(asset($sambutan['foto'])); ?>" width="200" class="rounded-circle shadow">
        <?php endif; ?>
        <div style="max-width:600px;">
            <h2><?php echo e($sambutan['judul'] ?? ''); ?></h2>
            <p class="text-muted"><?php echo e($sambutan['teks'] ?? ''); ?></p>
        </div>
    </section>

    
    <section class="container mb-5">
        <h2 class="mb-4">📰 Berita Terbaru</h2>
        <div class="row g-4">
            <?php $__currentLoopData = $beritas ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100 d-flex flex-column">

                            
                            <?php if($b->gambar): ?>
                                <a href="<?php echo e(route('berita.show', $b->id)); ?>">
                                    <img src="<?php echo e(asset('storage/' . $b->gambar)); ?>" class="card-img-top"
                                        style="height:180px;object-fit:cover;">
                                </a>
                            <?php endif; ?>

                            
                            <div class="card-body flex-grow-1">
                                <a href="<?php echo e(route('berita.show', $b->id)); ?>" class="text-decoration-none text-dark">
                                    <h5><?php echo e(Str::limit($b->judul, 55)); ?></h5>
                                </a>
                                <p class="text-muted small">
                                    <?php echo e(Str::limit(strip_tags($b->isi), 90)); ?>

                                </p>
                            </div>

                            <!-- FOOTER: Like, Comment, Share -->
                            <div class="card-footer bg-light d-flex justify-content-between align-items-center small">

                                <!-- LIKE BUTTON -->
                                <button type="button" class="btn btn-link p-0 text-danger btn-like" data-id="<?php echo e($b->id); ?>">
                                    ❤️ <span id="like-count-<?php echo e($b->id); ?>"><?php echo e($b->likes_count ?? 0); ?></span>
                                </button>

                                <!-- KOMENTAR LINK -->
                                <a href="<?php echo e(route('berita.show', $b->id)); ?>#komentar" class="text-primary text-decoration-none">
                                    💬 <?php echo e($b->comments_count ?? 0); ?> Komentar
                                </a>

                                <!-- SHARE: WhatsApp -->
                                <a target="_blank" href="https://wa.me/?text=<?php echo e(urlencode(route('berita.show', $b->id))); ?>"
                                    class="d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                                        fill="#25D366">
                                        <path
                                            d="M20.52 3.48a11.92 11.92 0 0 0-16.94 16.94l-1.53 5.6 5.74-1.52a11.92 11.92 0 0 0 12.73-21.02zm-8.52 17.02c-1.53 0-2.83-.53-3.89-1.41l-.28-.21-3.41.9.91-3.32-.22-.29a8.98 8.98 0 1 1 6.89 4.33zm5.39-6.08c-.29-.15-1.73-.85-2-.95-.27-.1-.47-.15-.67.15-.2.3-.77.95-.95 1.15-.18.2-.36.21-.66.07-.29-.15-1.22-.45-2.33-1.44-.86-.76-1.44-1.7-1.61-2-.17-.3-.02-.46.13-.61.13-.13.29-.36.43-.55.14-.18.19-.3.29-.5.1-.2.05-.37-.03-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.51-.17 0-.37-.01-.57-.01s-.52.08-.79.37c-.27.28-1.03 1-1.03 2.44s1.06 2.83 1.21 3.03c.15.2 2.1 3.2 5.1 4.49.71.31 1.26.5 1.69.64.71.23 1.36.2 1.87.12.57-.09 1.73-.71 1.98-1.39.25-.68.25-1.27.18-1.39-.07-.11-.27-.18-.56-.32" />
                                    </svg>
                                </a>

                                <!-- SHARE: Facebook -->
                                <a target="_blank"
                                    href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(route('berita.show', $b->id))); ?>"
                                    class="d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                                        fill="#1877F2">
                                        <path
                                            d="M22.675 0h-21.35C.597 0 0 .597 0 1.326v21.348C0 23.403.597 24 1.326 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.794.143v3.24h-1.918c-1.504 0-1.795.715-1.795 1.762v2.31h3.587l-.467 3.622h-3.12V24h6.116C23.403 24 24 23.403 24 22.674V1.326C24 .597 23.403 0 22.675 0z" />
                                    </svg>
                                </a>

                                <!-- COPY LINK -->
                                <a href="#" class="btn-copy d-flex align-items-center justify-content-center"
                                    data-link="<?php echo e(route('berita.show', $b->id)); ?>" style="width:32px;height:32px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="#555">
                                        <path
                                            d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z" />
                                    </svg>
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>
    <style>
        /* ===== SLIDER AMAN TANPA POTONG ===== */
        .slider-section {
            width: 100%;
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .slider-container {
            width: 100%;
            overflow: hidden;
        }

        .slider-track {
            display: flex;
            transition: transform 0.6s ease;
        }

        /* DESKTOP: 3 GAMBAR */
        .slide-item {
            flex: 0 0 33.3333%;
            padding: 0 8px;
        }

        .slide-item img {
            width: 100%;
            height: auto;
            /* ⬅️ PENTING: JANGAN DIKUNCI */
            object-fit: contain;
            /* ⬅️ UTUH 100% */
            background: #f5f5f5;
            /* biar rapi kalau beda rasio */
            border-radius: 10px;
        }

        /* TABLET: 2 GAMBAR */
        @media (max-width: 992px) {
            .slide-item {
                flex: 0 0 50%;
            }
        }

        /* HP: 1 GAMBAR */
        @media (max-width: 576px) {
            .slide-item {
                flex: 0 0 100%;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            /* ===== SLIDER OTOMATIS ===== */
            const track = document.getElementById('sliderTrack');
            if (track) {
                const slides = Array.from(track.children);
                let index = 0;

                function getVisibleCount() {
                    const containerWidth = track.parentElement.offsetWidth;
                    const slideWidth = slides[0].offsetWidth;
                    return Math.floor(containerWidth / slideWidth);
                }

                function slideMove() {
                    const visible = getVisibleCount();
                    index++;
                    if (index > slides.length - visible) index = 0;
                    const slideWidth = slides[0].offsetWidth;
                    track.style.transform = `translateX(-${index * slideWidth}px)`;
                }

                let interval = setInterval(slideMove, 3000);

                // responsif saat resize
                window.addEventListener('resize', () => {
                    track.style.transition = 'none';
                    slideMove();
                    setTimeout(() => track.style.transition = 'transform 0.5s ease-in-out', 50);
                });
            }

            /* ===== LIKE ===== */
            document.querySelectorAll('.btn-like').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    fetch(`/berita/${id}/like`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                            'Accept': 'application/json'
                        }
                    }).then(res => res.json()).then(data => {
                        document.getElementById('like-count-' + id).innerText = data.count;
                    });
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('footer'); ?>
    <footer class="bg-dark text-white py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <p class="mb-2 mb-md-0">
                &copy; <?php echo e(date('Y')); ?> Bagian Protokol dan Komunikasi Pimpinan
            </p>
            <div class="d-flex gap-3">
                <a target="_blank" href="https://wa.me/?text=<?php echo e(urlencode(url('/'))); ?>" class="text-success">WhatsApp</a>
                <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url('/'))); ?>"
                    class="text-primary">Facebook</a>
                <a href="#" onclick="navigator.clipboard.writeText('<?php echo e(url('/')); ?>');alert('Link disalin');"
                    class="text-light">Copy Link</a>
            </div>
        </div>
    </footer>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/beranda.blade.php ENDPATH**/ ?>