

<?php $__env->startSection('title', 'Layanan Prokopim'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">

        <h2 class="page-title">Layanan Protokol & Komunikasi Pimpinan</h2>
        <p class="page-subtitle">
            Layanan resmi Bagian Protokol dan Komunikasi Pimpinan Sekretariat Daerah Kabupaten Sumbawa
        </p>

        <div class="layanan-grid">

            
            <div class="layanan-card">
                <img src="<?php echo e(asset('struktur/didin.png')); ?>" class="foto" alt="Kasubbag Protokol">

                <h3>Didin Romanuddin, S. STP, MA</h3>
                <span class="jabatan">Kasubbag Protokol</span>

                <p class="deskripsi">
                    Melayani pendampingan protokol pimpinan, tata tempat, tata upacara,
                    serta penyelenggaraan acara resmi.
                </p>

                <div class="kontak">
                    <a href="tel:081917606353" title="Telepon">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="mailto:didin.rohmanuddin@gmail.com" title="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="https://wa.me/6281917606353" target="_blank" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

            </div>

            
            <div class="layanan-card">
                <img src="<?php echo e(asset('struktur/yuni.png')); ?>" class="foto" alt="Kasubbag Kehumasan">

                <h3>Yuni Handayani, S. IP, M. AK</h3>
                <span class="jabatan">Analisis Kebijakan Ahli Muda</span>

                <p class="deskripsi">
                    Melayani publikasi kegiatan pimpinan, rilis berita resmi,
                    hubungan media, dan klarifikasi informasi.
                </p>

                <div class="kontak">
                    <a href="tel:081909065090" title="Telepon">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="mailto:bungadaritamanfirdaus@gmail.com" title="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="https://wa.me/6281909065090" target="_blank" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            
            <div class="layanan-card">
                <img src="<?php echo e(asset('struktur/firman.png')); ?>" class="foto" alt="Kasubbag Dokumentasi">

                <h3>Firmansyah, S. AP</h3>
                <span class="jabatan">Analis Kebijakan Ahli Muda</span>

                <p class="deskripsi">
                    Melayani dokumentasi foto dan video kegiatan pimpinan,
                    arsip pidato, serta pengelolaan galeri resmi.
                </p>


                <div class="kontak">
                    <a href="tel:0811382222" title="Telepon">
                        <i class="fas fa-phone"></i>
                    </a>
                    <a href="mailto:gie.anakkuduaduanya@gmail.com" title="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <a href="https://wa.me/62811382222" target="_blank" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* ===== CONTAINER ===== */
        .container {
            max-width: 1140px;
            margin: auto;
            padding: 24px;
        }

        /* ===== TITLE ===== */
        .page-title {
            text-align: center;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -.3px;
            margin-bottom: 6px;
            color: #1f2937;
        }

        .page-subtitle {
            text-align: center;
            color: #6b7280;
            font-size: 15px;
            max-width: 720px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        /* ===== GRID ===== */
        .layanan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
        }

        /* ===== CARD ===== */
        .layanan-card {
            background: linear-gradient(180deg, #ffffff, #f9fafb);
            border-radius: 18px;
            padding: 30px 26px;
            text-align: center;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.06),
                0 1px 2px rgba(0, 0, 0, 0.04);
            transition: transform .35s ease, box-shadow .35s ease;
            position: relative;
            overflow: hidden;
        }

        .layanan-card h3 {
            font-size: 17px;
            /* ukuran nama */
            font-weight: 600;
            color: #111827;
            margin-bottom: 6px;
            line-height: 1.4;
        }


        .layanan-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top, rgba(37, 99, 235, .08), transparent 60%);
            opacity: 0;
            transition: .4s;
        }

        .layanan-card:hover::before {
            opacity: 1;
        }

        .layanan-card:hover {
            transform: translateY(-8px);
            box-shadow:
                0 20px 45px rgba(0, 0, 0, 0.12),
                0 4px 10px rgba(0, 0, 0, 0.06);
        }

        /* ===== FOTO ===== */
        .foto {
            width: 135px;
            height: 135px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 18px;
            border: 4px solid #fff;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .12);
        }

        /* ===== JABATAN ===== */
        .jabatan {
            display: inline-block;
            font-size: 13px;
            font-weight: 500;
            color: #2563eb;
            background: rgba(37, 99, 235, .08);
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        /* ===== DESKRIPSI ===== */
        .deskripsi {
            font-size: 14px;
            color: #374151;
            line-height: 1.65;
            margin-bottom: 22px;
        }

        /* ===== KONTAK ICON ===== */
        .kontak {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .kontak a {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #334155;
            font-size: 18px;
            text-decoration: none;
            transition: all .3s ease;
        }

        /* Hover elegan */
        .kontak a:hover {
            transform: translateY(-3px) scale(1.05);
            color: #fff;
            box-shadow: 0 10px 22px rgba(0, 0, 0, .18);
        }

        /* Warna spesifik icon */
        .kontak a .fa-phone {
            color: #4400ff;
        }

        .kontak a .fa-envelope {
            color: #f5aa08;
        }

        .kontak a .fa-whatsapp {
            color: #22c55e;
        }

        .layanan-card::before {
            z-index: 1;
        }

        .kontak {
            position: relative;
            z-index: 2;
        }


        .kontak a:hover .fa-phone,
        .kontak a:hover .fa-envelope,
        .kontak a:hover .fa-whatsapp {
            color: #fff;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 640px) {
            .page-title {
                font-size: 24px;
            }

            .foto {
                width: 120px;
                height: 120px;
            }
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/layanan.blade.php ENDPATH**/ ?>