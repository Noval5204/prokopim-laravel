
<?php $__env->startSection('title', 'Pidato Pimpinan Daerah'); ?>

<?php $__env->startSection('content'); ?>
    <div style="max-width:800px;margin:40px auto;">

        <h2 style="color:#1e40af;margin-bottom:20px;">Pidato Pimpinan Daerah</h2>

        
        <form method="GET" action="<?php echo e(route('pidato.index')); ?>"
            style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
            <select name="tahun" onchange="this.form.submit()"
                style="padding:8px;border-radius:8px;border:1px solid #cbd5e1;">
                <option value="">Pilih Tahun</option>
                <?php for($t = 2025; $t <= 2030; $t++): ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(request('tahun') == $t ? 'selected' : ''); ?>><?php echo e($t); ?></option>
                <?php endfor; ?>
            </select>

            <select name="bulan" onchange="this.form.submit()"
                style="padding:8px;border-radius:8px;border:1px solid #cbd5e1;">
                <option value="">Pilih Bulan</option>
                <?php
                    $bulan = [
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember'
                    ];
                ?>
                <?php $__currentLoopData = $bulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(request('bulan') == $key ? 'selected' : ''); ?>><?php echo e($nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </form>

        
        <?php if($pidatos->count()): ?>
            <?php $__currentLoopData = $pidatos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    style="background:#f9fafb;padding:15px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.1);margin-bottom:15px;">
                    <h4 style="margin:0;color:#1e3a8a;"><?php echo e($p->judul); ?></h4>
                    <small style="color:#64748b;"><?php echo e(\Carbon\Carbon::parse($p->tanggal)->format('d F Y')); ?></small>
                    <div style="margin-top:8px;">
                        <a href="<?php echo e(asset('storage/' . $p->file_pidato)); ?>" target="_blank"
                            style="color:#2563eb;text-decoration:none;">📄 Download / Baca</a>
                        <a href="<?php echo e(route('pidato.edit', $p->id)); ?>" style="margin-left:10px;color:#16a34a;">✏️ Edit</a>
                        <form action="<?php echo e(route('pidato.destroy', $p->id)); ?>" method="POST" style="display:inline-block;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" onclick="return confirm('Hapus pidato ini?');"
                                style="background:none;border:none;color:red;cursor:pointer;margin-left:5px;">🗑️ Hapus</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p>Belum ada pidato untuk filter yang dipilih.</p>
        <?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/pidato/index.blade.php ENDPATH**/ ?>