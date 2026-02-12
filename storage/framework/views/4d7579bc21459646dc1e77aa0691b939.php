

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2 class="my-4">Tambah Video</h2>

        <form action="<?php echo e(route('dashboard.galeri.video.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" value="<?php echo e(old('judul')); ?>" required>
            </div>

            
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"
                    placeholder="Masukkan keterangan video..."><?php echo e(old('deskripsi')); ?></textarea>
            </div>

            
            <div class="mb-3">
                <label class="form-label">Upload File Video (MP4, MOV, AVI)</label>
                <input type="file" name="file" class="form-control">
            </div>

            
            <div class="mb-3">
                <label class="form-label">YouTube ID</label>
                <input type="text" name="youtube_id" class="form-control" placeholder="Contoh: dQw4w9WgXcQ"
                    value="<?php echo e(old('youtube_id')); ?>">

                <small class="text-muted">
                    Isi salah satu: Upload File atau YouTube ID
                </small>
            </div>

            
            <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="text-danger mb-2">
                    <?php echo e($message); ?>

                </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            
            <button class="btn btn-success">Simpan</button>
            <a href="<?php echo e(route('dashboard.galeri.video.index')); ?>" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/galeri/video/create.blade.php ENDPATH**/ ?>