

<?php $__env->startSection('title','Visi & Misi'); ?>

<?php $__env->startSection('content'); ?>

<style>
/* ================================
   POSTER MODERN PEMDA
   - Background Istana Dalam Loka
   - Logo di tengah
================================ */

.poster-gov {
    position: relative;
    min-height: 100vh;
    padding: 120px 0;
    background: #020617;
    color: #ffd13b;
    overflow: hidden;
    font-family: 'Inter', 'Poppins', sans-serif;
}

/* BACKGROUND ISTANA DALAM LOKA */
.poster-gov::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url('<?php echo e(asset("bupati/istana.png")); ?>') center/cover no-repeat;
    opacity: 0.25; /* transparansi agar modern */
    filter: grayscale(0.8) contrast(1.1);
    z-index: 1;
}

/* CONTENT */
.poster-container {
    position: relative;
    z-index: 2;
}

/* BIG TYPO */
.poster-title {
    font-size: 92px;
    font-weight: 900;
    line-height: 0.9;
    letter-spacing: -2px;
    margin-bottom: 60px;
}

.poster-title span {
    display: block;
    color: #0004ff;
}

/* FIGURES */
.poster-figures {
    position: relative;
    height: 520px;
    margin-bottom: 80px;
}

/* BUPATI & WAKIL */
.poster-figure {
    position: absolute;
    bottom: 0;
    width: 380px;
}

.poster-figure.left {
    left: 0;
}

.poster-figure.right {
    right: 0;
}

.poster-figure img {
    width: 100%;
    filter: drop-shadow(0 40px 80px rgba(0,0,0,0.8));
}

/* LOGO DI TENGAH */
.poster-logo {
    position: absolute;
    bottom: 220px; /* di antara foto mereka */
    left: 50%;
    transform: translateX(-50%);
    width: 140px;
    z-index: 3;
}

/* NAME TAG */
.poster-tag {
    position: absolute;
    bottom: 40px;
    left: 40px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    padding: 14px 20px;
    border-radius: 14px;
}

.poster-jabatan {
    font-size: 12px;
    letter-spacing: 2px;
    opacity: 0.7;
}

.poster-nama {
    font-size: 18px;
    font-weight: 800;
}

/* VISI MISI BLOCK */
.poster-grid {
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 80px;
}

.poster-box {
    padding: 40px;
    border-left: 4px solid #38bdf8;
}

.poster-box h3 {
    font-size: 14px;
    letter-spacing: 3px;
    margin-bottom: 20px;
    opacity: 0.7;
}

.poster-visi p {
    font-size: 26px;
    font-weight: 700;
}

.poster-misi ol {
    font-size: 18px;
}

.poster-misi li {
    margin-bottom: 14px;
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .poster-title {
        font-size: 56px;
    }

    .poster-figures {
        height: auto;
    }

    .poster-figure {
        position: relative;
        width: 100%;
        margin-bottom: 40px;
    }

    .poster-logo {
        position: relative;
        bottom: auto;
        left: auto;
        transform: none;
        display: block;
        margin: 0 auto 40px;
    }

    .poster-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
}
</style>

<section class="poster-gov">
    <div class="container poster-container">

        <!-- BIG TITLE -->
        <div class="poster-title">
            VISI<br>
            <span>MISI</span>
        </div>

        <!-- FIGURES + LOGO -->
        <div class="poster-figures">
            <div class="poster-figure left">
                <img src="<?php echo e(asset('bupati/bupati.png')); ?>">
                <div class="poster-tag">
                    <div class="poster-jabatan">BUPATI SUMBAWA</div>
                    <div class="poster-nama">Ir. H. Syarafuddin Jarot, M.P</div>
                </div>
            </div>

            <div class="poster-figure right">
                <img src="<?php echo e(asset('bupati/wakil-bupati.png')); ?>">
                <div class="poster-tag">
                    <div class="poster-jabatan">WAKIL BUPATI SUMBAWA</div>
                    <div class="poster-nama">Drs. H. Mohamad Ansori</div>
                </div>
            </div>

            <!-- LOGO DI TENGAH -->
            <img class="poster-logo" src="<?php echo e(asset('bupati/logo-sumbawa.png')); ?>">
        </div>

        <!-- VISI & MISI -->
        <div class="poster-grid">
            <div class="poster-box poster-visi">
                <h3>VISI</h3>
                <p>
                    "Sumbawa Unggul, Maju dan Sejahtera."
                </p>
            </div>

            <div class="poster-box poster-misi">
                <h3>MISI</h3>
                <ol>
                    <li>Pembangunan Sumber Daya Manusia dan sosialisasi Budaya Unggul.</li>
                    <li>Pembangunan sumber Daya Pememrintahan dan Birokrasi Unggul.</li>
                    <li>Pembangunana Sumber Daya Alam, Lingkungan dan Infrastruktur Unggul.</li>
                    <li>Pembangunan Perekonomian Maju.</li>
                    <li>Pembangunan Masyarakat Sejahtera.</li>
                </ol>
            </div>
        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/profil/visi-misi.blade.php ENDPATH**/ ?>