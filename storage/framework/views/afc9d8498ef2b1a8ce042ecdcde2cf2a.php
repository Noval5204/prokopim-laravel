

<?php $__env->startSection('title', 'Struktur Organisasi'); ?>

<?php $__env->startSection('content'); ?>

    <style>
        /* =====================================
               RESET GLOBAL
            ===================================== */
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            background: #fff;
        }

        /* =====================================
               CONTAINER GLOBAL
            ===================================== */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 12px;
        }

        /* =====================================
               STRUKTUR WRAPPER
            ===================================== */
        .struktur-wrapper {
            position: relative;
            width: 100%;
            min-height: 100vh;
            padding: 90px 0 160px;
            overflow-x: hidden;
            isolation: isolate;
        }

        .struktur-wrapper::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url("../img/logo-prokopim.png") no-repeat center top;
            background-size: 220px;
            opacity: 0.05;
            z-index: 0;
            pointer-events: none;
        }

        /* =====================================
               JUDUL
            ===================================== */
        .struktur-wrapper h2 {
            text-align: center;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 36px;
            position: relative;
            z-index: 2;
        }

        /* =====================================
               TREE
            ===================================== */
        .tree {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        /* =====================================
               NODE
            ===================================== */
        .node {
            background: #fff;
            width: 140px;
            padding: 8px 6px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
        }

        .node img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #0d6efd;
            display: block;
            margin: 0 auto 6px;
        }

        /* =====================================
               TEXT
            ===================================== */
        .position {
            font-size: 11px;
            font-weight: 700;
            color: #0d6efd;
        }

        .name {
            font-size: 12px;
            line-height: 1.2;
        }

        .nip {
            font-size: 11px;
            color: #555;
        }

        /* =====================================
               GARIS
            ===================================== */
        .line-vertical {
            width: 2px;
            height: 18px;
            background: #0d6efd;
            margin: 6px auto;
        }

        .line-horizontal {
            width: 100%;
            max-width: 420px;
            height: 2px;
            background: #0d6efd;
            margin: 0 auto 18px;
        }

        /* =====================================
               KEPALA BAGIAN
            ===================================== */
        .kepala-bagian {
            width: 160px;
        }

        /* =====================================
               KASUBBAG ROW (INTI MASALAH)
            ===================================== */
        .kasubag-row {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 10px;
            width: 100%;
        }

        /* SETIAP KOLOM KASUBBAG */
        .kasubag-row>div {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* =====================================
               ANGGOTA (AMAN 100%)
            ===================================== */
        .anggota-list {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 8px;
        }

        .anggota-list .node {
            margin-bottom: 12px;
        }

        /* =====================================
               FOOTER
            ===================================== */
        .gov-footer {
            background-image: url("../img/kantor.jpg");
            background-repeat: no-repeat;
            background-position: center bottom;
            background-size: cover;
            color: #fff;
            position: relative;
            isolation: isolate;
        }

        .gov-footer::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(77, 77, 77, .88);
            z-index: 0;
        }

        .gov-footer-container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            margin: auto;
            padding: 28px 20px;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 28px;
        }

        .gov-footer-bottom {
            background: rgba(0, 0, 0, .25);
            text-align: center;
            padding: 8px 20px;
            font-size: 12px;
        }

        @media (max-width: 768px) {

            .container {
                padding: 0 6px;
            }

            /* ================= TREE TETAP 3 KOLOM ================= */
            .kasubag-row {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 4px;
                /* 🔑 dipersempit */
                width: 100%;
            }

            .kasubag-row>div {
                flex: 1;
                min-width: 0;
            }

            /* ================= NODE DIPERKECIL AGAR MUAT ================= */
            .node {
                width: 104px;
                /* 🔥 KUNCI UTAMA */
                padding: 6px 4px;
                border-radius: 12px;
            }

            .node img {
                width: 42px;
                height: 42px;
                margin-bottom: 4px;
            }

            /* ================= TEXT DIKOMPRES ================= */
            .position {
                font-size: 9.5px;
                line-height: 1.1;
            }

            .name {
                font-size: 10px;
                line-height: 1.15;
            }

            .nip {
                font-size: 9px;
                line-height: 1.1;
            }

            /* ================= GARIS DISAMAKAN ================= */
            .line-horizontal {
                max-width: 260px;
                height: 2px;
                margin-bottom: 14px;
            }

            .line-vertical {
                height: 14px;
                width: 2px;
            }

            /* ================= ANGGOTA ================= */
            .anggota-list {
                margin-top: 6px;
            }

            .anggota-list .node {
                margin-bottom: 10px;
            }

            /* ================= FOOTER ================= */
            .gov-footer-container {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="container struktur-wrapper">

        <h2 class="text-center fw-bold text-primary mb-5" style="position: relative; z-index: 1;">
            Struktur Organisasi PROKOPIM
        </h2>

        <div class="tree">

            <!-- KEPALA BAGIAN -->
            <div class="node kepala-bagian">
                <img src="<?php echo e(asset('struktur/kabag.png')); ?>" alt="Kepala Bagian">
                <div class="position">Kepala Bagian</div>
                <div class="name">Syahruddin, S. Sos</div>
                <div class="nip">NIP 199700105 199303 1 009</div>
            </div>

            <!-- GARIS VERTICAL KE KASUBAG -->
            <div class="line-vertical" style="height: 30px;"></div>

            <!-- GARIS HORIZONTAL DENGAN 3 PANAH KE BAWAH -->
            <div class="line-horizontal"></div>

            <!-- KASUBAG -->
            <div class="kasubag-row">

                <!-- PROTOKOL -->
                <div>
                    <div class="node">
                        <img src="<?php echo e(asset('struktur/didin.png')); ?>" alt="Kasubag Protokol">
                        <div class="position">Kasubag Protokol</div>
                        <div class="name">Didin Rohmanuddin, S. STP, M.A</div>
                        <div class="nip">NIP 19920322 201507 1 002</div>
                    </div>

                    <div class="line-vertical" style="height: 20px;"></div>

                    <div class="anggota-list">
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/karmila.png')); ?>" alt="Anggota 1">
                            <div class="position">Anggota</div>
                            <div class="name">Karmila Dewi Ayudianingsih, S. E</div>
                            <div class="nip">NIP 19800514 201001 2 018</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/febby.png')); ?>" alt="Anggota 2">
                            <div class="position">Anggota</div>
                            <div class="name">Indah Febrianty</div>
                            <div class="nip">NIP 19830206 201001 2 006</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/iwan.png')); ?>" alt="Anggota 3">
                            <div class="position">Anggota</div>
                            <div class="name">Ihwan Syarif</div>
                            <div class="nip">NIP 19830508 200901 1 013</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/handa.png')); ?>" alt="Anggota 4">
                            <div class="position">Anggota</div>
                            <div class="name">Ani Handayani, S. I. Kom</div>
                            <div class="nip">NIP 19950507 202506 2 003</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/rahma.png')); ?>" alt="Anggota 5">
                            <div class="position">Anggota</div>
                            <div class="name">Rahmatullah Assyihabi, S. I. Kom</div>
                            <div class="nip">NIP 20000421 202506 2 005</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/edy.png')); ?>" alt="Anggota 6">
                            <div class="position">Anggota</div>
                            <div class="name">Edy Rahmat</div>
                            <div class="nip">NIP 19810730 201001 1 013</div>
                        </div>
                    </div>
                </div>

                <!-- KOPIM -->
                <div>
                    <div class="node">
                        <img src="<?php echo e(asset('struktur/yuni.png')); ?>" alt="Kasubag Kopim">
                        <div class="position">Kasubbag Analis Kebijakan Ahli Muda</div>
                        <div class="name">Yuni Handayani, S. IP, M. Ak</div>
                        <div class="nip">NIP 19830320 201001 2 016</div>
                    </div>

                    <div class="line-vertical" style="height: 20px;"></div>

                    <div class="anggota-list">
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/geger.png')); ?>" alt="Anggota 1">
                            <div class="position">Anggota</div>
                            <div class="name">Geger Nuri, S. H</div>
                            <div class="nip">NIP 19941120 201903 1 001</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/astri.png')); ?>" alt="Anggota 2">
                            <div class="position">Anggota</div>
                            <div class="name">Astri Milawati</div>
                            <div class="nip">NIP 19820306 201001 2 006</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/indah.png')); ?>" alt="Anggota 3">
                            <div class="position">Anggota</div>
                            <div class="name">Indah Puspporini, S. Sos</div>
                            <div class="nip">NIP 19820618 201501 2 001</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/qiqi.png')); ?>" alt="Anggota 4">
                            <div class="position">Anggota</div>
                            <div class="name">Risky Asriana Jaelani, S. I. Kom</div>
                        </div>
                    </div>
                </div>

                <!-- DOKPIM -->
                <div>
                    <div class="node">
                        <img src="<?php echo e(asset('struktur/firman.png')); ?>" alt="Kasubag Dokpim">
                        <div class="position">Kasubbag Analis Kebijakan Ahli Muda</div>
                        <div class="name">Firmansyah, S. Ap</div>
                        <div class="nip">NIP 19810628 201001 1 002</div>
                    </div>

                    <div class="line-vertical" style="height: 20px;"></div>

                    <div class="anggota-list">
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/ayu.png')); ?>" alt="Anggota 1">
                            <div class="position">Anggota</div>
                            <div class="name">Ayu Novitha, S. Sos, M. M. Inov</div>
                            <div class="nip">NIP 19761107 200701 2 014</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/ida.png')); ?>" alt="Anggota 2">
                            <div class="position">Anggota</div>
                            <div class="name">Ida Hamidah</div>
                            <div class="nip">NIP 19800717 200801 2 024</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/anderi.png')); ?>" alt="Anggota 3">
                            <div class="position">Anggota</div>
                            <div class="name">Anderi Ikraman, S. I. Kom</div>
                            <div class="nip">NIP 19810507 202521 1 080</div>
                        </div>
                        <div class="line-vertical" style="height: 20px;"></div>
                        <div class="node">
                            <img src="<?php echo e(asset('struktur/wahyu.png')); ?>" alt="Anggota 4">
                            <div class="position">Anggota</div>
                            <div class="name">Wahyu Raman Maulana, S. E</div>
                            <div class="nip">NIP 20000306 202521 1 044</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/profil/struktur.blade.php ENDPATH**/ ?>