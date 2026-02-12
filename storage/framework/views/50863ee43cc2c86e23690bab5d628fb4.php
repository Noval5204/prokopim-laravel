

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2 class="my-4">Dashboard Galeri</h2>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card text-center p-4">
                <h3>Galeri Foto</h3>
                <p>Kelola semua foto di sini</p>
                <a href="<?php echo e(route('dashboard.galeri.foto.index')); ?>" class="btn btn-primary">Masuk</a>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card text-center p-4">
                <h3>Galeri Video</h3>
                <p>Kelola semua video di sini</p>
                <a href="<?php echo e(route('dashboard.galeri.video.index')); ?>" class="btn btn-primary">Masuk</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/galeri/index.blade.php ENDPATH**/ ?>