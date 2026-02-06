

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2 class="my-4">Galeri Video</h2>

    <?php if($videos->isEmpty()): ?>
        <p>Tidak ada video tersedia.</p>
    <?php else: ?>
        <div class="row">
            <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 mb-4">
                    <div class="card p-2">
                        <h5><?php echo e($video->judul); ?></h5>

                        <?php if($video->file): ?>
                            <video width="100%" controls>
                                <source src="<?php echo e(asset('storage/' . $video->file)); ?>" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        <?php elseif($video->youtube_id): ?>
                            <iframe width="100%" height="200" src="https://www.youtube.com/embed/<?php echo e($video->youtube_id); ?>" frameborder="0" allowfullscreen></iframe>
                        <?php else: ?>
                            <p>Tidak ada video tersedia</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/galeri/video/index.blade.php ENDPATH**/ ?>