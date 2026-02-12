

<?php $__env->startSection('content'); ?>

<style>
    .card {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    .filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
        align-items: center;
    }

    .filter-bar select,
    .filter-bar button,
    .filter-bar a {
        padding: 8px 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .btn-primary {
        background: #0d6efd;
        color: #fff;
        border: none;
    }

    .btn-secondary {
        background: #6c757d;
        color: #fff;
        border: none;
        text-decoration: none;
    }

    .btn-success {
        background: #198754;
        color: #fff;
        border: none;
        text-decoration: none;
        margin-left: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table thead {
        background: #f1f3f5;
    }

    table th, table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    table tbody tr:hover {
        background: #f8f9fa;
    }

    .action a {
        margin-right: 8px;
        color: #0d6efd;
        text-decoration: none;
        font-weight: 500;
    }

    .action button {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
    }

    .empty {
        text-align: center;
        padding: 20px;
        color: #6c757d;
    }
</style>

<div class="card">
    <h2 style="margin-bottom:15px;">📄 Daftar Pidato</h2>


<form method="GET" class="filter-bar">
    <input
        type="number"
        name="tahun"
        placeholder="Ketik Tahun (contoh: 2024)"
        value="<?php echo e(request('tahun')); ?>"
        min="1900"
        max="<?php echo e(now()->year); ?>"
    >

    <select name="bulan">
        <option value="">Pilih Bulan</option>
        <?php $__currentLoopData = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $nama): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($num); ?>" <?php echo e(request('bulan') == $num ? 'selected' : ''); ?>>
                <?php echo e($nama); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <button type="submit" class="btn btn-primary">
        🔍 Search
    </button>

    <a href="<?php echo e(url()->current()); ?>" class="btn btn-secondary">
        🔄️ Reset
    </a>
</form>


    
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal Upload</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pidatos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($p->judul); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($p->tanggal)->translatedFormat('d F Y')); ?></td>
                    <td class="action">
                        <a href="<?php echo e(asset('storage/' . $p->file_pidato)); ?>" target="_blank">
                            Download
                        </a>

                        <?php if(request()->routeIs('dashboard.*')): ?>
                            <a href="<?php echo e(route('dashboard.pidato.edit', $p)); ?>">Edit</a>

                            <form action="<?php echo e(route('dashboard.pidato.destroy', $p)); ?>"
                                  method="POST" style="display:inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button onclick="return confirm('Yakin hapus pidato?')">
                                    Hapus
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="3" class="empty">
                        Tidak ada pidato ditemukan
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/pidato/index.blade.php ENDPATH**/ ?>