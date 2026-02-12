

<?php $__env->startSection('title', 'Berita'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container my-4">
        <h4 class="fw-semibold mb-3">Berita</h4>

        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($item->judul); ?></h5>
                            <p class="card-text text-muted"><?php echo e($item->created_at->format('d M Y')); ?></p>
                            <a href="<?php echo e(route('berita.show', $item->id)); ?>" class="btn btn-primary btn-sm">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center text-muted">
                    Belum ada berita tersedia
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/berita/index.blade.php ENDPATH**/ ?>