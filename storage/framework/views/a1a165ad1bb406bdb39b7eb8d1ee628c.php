

<?php $__env->startSection('title','Gambaran Umum'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">

    <!-- Judul Halaman -->
    <h2 class="mb-4 text-primary">Gambaran Umum Instansi</h2>

    <!-- Bagian Ulasan + Foto Kepala Bagian -->
    <div class="row align-items-center">
        <!-- Foto Kepala Bagian -->
        <div class="col-md-4 text-center mb-3 mb-md-0">
            <div class="card shadow-sm border-0">
                <img src="<?php echo e(asset('struktur/kabag.png')); ?>" class="card-img-top rounded" alt="Kepala Bagian">
                <div class="card-body text-center">
                    <strong class="card-title mb-1">SYAHRUDDIN, S. Sos</strong>
                    <p class="card-text text-muted">Kepala Bagian PROKOPIM</p>
                </div>
            </div>
        </div>

        <!-- Teks Ulasan -->
        <div class="col-md-8">
            <p class="lead">
                PROKOPIM (Protokol dan Komunikasi Pimpinan) Sekda Kabupaten Sumbawa adalah instansi yang bertugas 
                membantu Sekretariat Daerah dalam menyelenggarakan protokol pemerintahan, komunikasi pimpinan, 
                dan dokumentasi kegiatan resmi. PROKOPIM menjadi penghubung antara pemerintah daerah dan masyarakat, 
                mendukung kelancaran tugas pimpinan dalam berbagai kegiatan resmi dan strategis, serta memastikan 
                setiap kegiatan pemerintah berjalan profesional dan tertata.
            </p>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/profil/gambaran-umum.blade.php ENDPATH**/ ?>