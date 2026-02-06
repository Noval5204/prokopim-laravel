

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2 class="my-4">Galeri Foto</h2>

    <?php if($fotos->isEmpty()): ?>
        <p>Tidak ada foto tersedia.</p>
    <?php else: ?>
        <div class="row">
            <?php $__currentLoopData = $fotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="<?php echo e(asset('storage/' . $foto->gambar)); ?>" class="card-img-top" alt="Foto">
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/galeri/foto/index.blade.php ENDPATH**/ ?>