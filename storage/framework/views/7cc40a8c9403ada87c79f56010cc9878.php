

<?php $__env->startSection('title', 'Kontak'); ?>

<?php $__env->startSection('content'); ?>

    <style>
        .kontak-header {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            color: #fff;
            border-radius: 16px;
            padding: 40px 20px;
            text-align: center;
            margin-bottom: -70px;
        }

        .kontak-card {
            border-radius: 18px;
            backdrop-filter: blur(6px);
        }

        .icon-box {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #fff;
        }
    </style>

    <div class="container my-5">

        <!-- HEADER -->
        <div class="kontak-header shadow">
            <h2 class="fw-bold mb-2">Hubungi Kami</h2>
            <p class="mb-0 opacity-75">
                Bagian Protokol & Komunikasi Pimpinan<br>
                Sekretariat Daerah Kabupaten Sumbawa
            </p>
        </div>

        <!-- CARD UTAMA -->
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="card kontak-card shadow-lg border-0">
                    <div class="card-body p-4 pt-5">

                        <div class="row g-4">

                            <!-- ALAMAT -->
                            <div class="col-md-12 d-flex">
                                <div class="icon-box bg-danger me-3">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Alamat Kantor</h6>
                                    <p class="mb-0 text-muted">
                                        Jl. Garuda No. 1 Sumbawa Besar<br>
                                        Komplek Kantor Bupati Sumbawa<br>
                                        Kelurahan Uma Sima<br>
                                        Kabupaten Sumbawa – NTB
                                    </p>
                                </div>
                            </div>

                            <!-- EMAIL -->
                            <div class="col-md-6 d-flex">
                                <div class="icon-box bg-success me-3">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Email Resmi</h6>
                                    <a href="mailto:prokopim@sumbawakab.go.id" class="text-decoration-none">
                                        prokopim@sumbawakab.go.id
                                    </a>
                                </div>
                            </div>

                            <!-- TELEPON -->
                            <div class="col-md-6 d-flex">
                                <div class="icon-box bg-primary me-3">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Telepon Kantor</h6>
                                    <a href="tel:037121632" class="text-decoration-none">
                                        (0371) 21632
                                    </a>
                                </div>
                            </div>

                        </div>

                        <hr class="my-4">

                        <!-- CTA -->
                        <div class="text-center">
                            <a href="mailto:prokopim@sumbawakab.go.id" class="btn btn-primary px-4 rounded-pill">
                                <i class="bi bi-send-fill me-1"></i> Kirim Email
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/kontak.blade.php ENDPATH**/ ?>