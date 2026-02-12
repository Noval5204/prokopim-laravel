

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2 class="my-4">Dashboard Galeri Video</h2>

        <a href="<?php echo e(route('dashboard.galeri.video.create')); ?>" class="btn btn-primary mb-3">
            ➕ Tambah Video
        </a>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Judul</th>
                    <th width="200">Preview</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($videos->firstItem() + $i); ?></td>
                        <td><?php echo e($video->judul); ?></td>
                        <td>
                            <?php if($video->file): ?>
                                <video width="180" height="100" controls>
                                    <source src="<?php echo e($video->url); ?>">
                                </video>
                            <?php elseif($video->youtube_id): ?>
                                <iframe width="180" height="100" src="<?php echo e($video->url); ?>" frameborder="0"></iframe>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo e(route('dashboard.galeri.video.edit', $video->id)); ?>" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="<?php echo e(route('dashboard.galeri.video.destroy', $video->id)); ?>" method="POST"
                                style="display:inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada video.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            <?php echo e($videos->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/galeri/video/dashboard.blade.php ENDPATH**/ ?>