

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
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .icon-box {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .logo-prokopim {
            max-width: 340px;
            height: auto;
            margin: 0 auto 25px;
            display: block;
        }

        a.text-decoration-none:hover {
            text-decoration: underline;
        }
    </style>

    <div class="container my-5">

        <!-- LOGO SVG -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 90" class="logo-prokopim">
            <g transform="translate(10,10)">
                <path d="M40 0 L75 12 V42
                         C75 65 55 78 40 85
                         C25 78 5 65 5 42
                         V12 Z" fill="#0d6efd" />
                <circle cx="40" cy="34" r="5" fill="#ffffff" />
                <path d="M28 34 Q40 22 52 34" stroke="#ffffff" stroke-width="3" fill="none" />
                <path d="M23 34 Q40 17 57 34" stroke="#ffffff" stroke-width="3" fill="none" />
            </g>
            <text x="110" y="38" font-size="22" font-weight="700" fill="#0d6efd" font-family="Arial, Helvetica, sans-serif">
                PROTOKOL & KOMUNIKASI
            </text>
            <text x="110" y="62" font-size="15" fill="#444" font-family="Arial, Helvetica, sans-serif">
                Pimpinan Setda Kabupaten Sumbawa
            </text>
        </svg>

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
                            <div class="col-12 d-flex align-items-start">
                                <div class="icon-box bg-danger me-3">
                                    <!-- SVG ICON Alamat -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                        fill="#fff">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5 14.5 7.62 14.5 9 13.38 11.5 12 11.5z" />
                                    </svg>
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
                            <div class="col-md-6 d-flex align-items-start">
                                <div class="icon-box bg-success me-3">
                                    <!-- SVG ICON Email -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                        fill="#fff">
                                        <path
                                            d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Email Resmi</h6>
                                    <a href="mailto:prokopim@sumbawakab.go.id" class="text-decoration-none">
                                        prokopim@sumbawakab.go.id
                                    </a>
                                </div>
                            </div>

                            <!-- TELEPON -->
                            <div class="col-md-6 d-flex align-items-start">
                                <div class="icon-box bg-primary me-3">
                                    <!-- SVG ICON Telepon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                                        fill="#fff">
                                        <path
                                            d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.21c1.21.48 2.53.73 3.88.73a1 1 0 011 1v3.5a1 1 0 01-1 1C10.48 22 2 13.52 2 3.5a1 1 0 011-1h3.5a1 1 0 011 1c0 1.35.25 2.67.73 3.88a1 1 0 01-.21 1.11l-2.2 2.2z" />
                                    </svg>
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
                                <!-- SVG ICON Send -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="currentColor" class="me-1">
                                    <path d="M2 21l21-9L2 3v7l15 2-15 2z" />
                                </svg>
                                Kirim Email
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/kontak.blade.php ENDPATH**/ ?>