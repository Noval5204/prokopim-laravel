

<?php $__env->startSection('title', 'Tugas & Fungsi'); ?>

<?php $__env->startSection('content'); ?>
    <style>
        .tf-wrapper {
            max-width: 900px;
            margin: auto;
        }

        .tf-header {
            margin-bottom: 30px;
            border-left: 5px solid #c62828;
            padding-left: 16px;
        }

        .tf-header h2 {
            font-size: 26px;
            font-weight: 700;
            color: #0f2a44;
            margin-bottom: 6px;
        }

        .tf-header p {
            font-size: 14px;
            color: #6b7280;
        }

        .tf-card {
            background: #fff;
            border-radius: 12px;
            padding: 26px;
            margin-bottom: 22px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .06);
        }

        .tf-card h4 {
            font-size: 18px;
            font-weight: 700;
            color: #0f2a44;
            margin-bottom: 14px;
        }

        .tf-card p,
        .tf-card li {
            font-size: 15px;
            line-height: 1.7;
        }

        .tf-card ul {
            padding-left: 18px;
        }

        .tf-card ul li {
            margin-bottom: 8px;
        }
    </style>

    <div class="tf-wrapper">
        <div class="tf-header">
            <h2>Tugas & Fungsi</h2>
            <p>Bagian Protokol dan Komunikasi Pimpinan</p>
        </div>

        <div class="tf-card">
            <h4>Tugas Pokok</h4>
            <p>
                Bagian Protokol dan Komunikasi Pimpinan mempunyai tugas melaksanakan
                koordinasi, fasilitasi, dan pelayanan protokol, komunikasi, serta
                dokumentasi pimpinan daerah.
            </p>
        </div>

        <div class="tf-card">
            <h4>Fungsi</h4>
            <ul>
                <li>Pelaksanaan tata protokol pimpinan daerah</li>
                <li>Pengelolaan komunikasi dan publikasi kegiatan pimpinan</li>
                <li>Dokumentasi kegiatan pimpinan daerah</li>
                <li>Koordinasi keprotokolan dengan perangkat daerah</li>
                <li>Pelayanan acara resmi dan kenegaraan</li>
            </ul>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/profil/tugas-fungsi.blade.php ENDPATH**/ ?>