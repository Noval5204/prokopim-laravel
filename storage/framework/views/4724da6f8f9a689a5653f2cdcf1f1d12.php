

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
                <a href="tel:081234567890" title="Telepon">📞</a>
                <a href="mailto:protokol@prokopim.sumbawakab.go.id" title="Email">✉️</a>
                <a href="https://wa.me/628" target="_blank" title="WhatsApp">💬</a>
            </div>
        </div>

        
        <div class="layanan-card">
            <img src="<?php echo e(asset('struktur/yuni.png')); ?>" class="foto" alt="Kasubbag Kehumasan">

            <h3>Yuni Handayani, S. IP, M. AK</h3>
            <span class="jabatan">analisis Kebijakan Ahli Muda</span>

            <p class="deskripsi">
                Melayani publikasi kegiatan pimpinan, rilis berita resmi,
                hubungan media, dan klarifikasi informasi.
            </p>

            <div class="kontak">
                <a href="tel:081909065090" title="Telepon">📞</a>
                <a href="mailto:kopim@prokopim.sumbawakab.go.id" title="Email">✉️</a>
                <a href="https://wa.me/6281909065090" target="_blank" title="WhatsApp">💬</a>
            </div>
        </div>

        
        <div class="layanan-card">
            <img src="<?php echo e(asset('struktur/firman.png')); ?>" class="foto" alt="Kasubbag Dokumentasi">

            <h3>Firmansyah, S. AP</h3>
            <span class="jabatan">Kasubbag Dokumentasi Pimpinan</span>

            <p class="deskripsi">
                Melayani dokumentasi foto dan video kegiatan pimpinan,
                arsip pidato, serta pengelolaan galeri resmi.
            </p>

            <div class="kontak">
                <a href="tel:0811382222" title="Telepon">📞</a>
                <a href="mailto:gie.anakkuduaduanya@gmail.com" title="Email">✉️</a>
                <a href="https://wa.me/62811382222" target="_blank" title="WhatsApp">💬</a>
            </div>
        </div>

    </div>
</div>

<style>
.container{
    max-width:1100px;
    margin:auto;
    padding:20px;
}
.page-title{
    text-align:center;
    margin-bottom:5px;
}
.page-subtitle{
    text-align:center;
    color:#666;
    margin-bottom:30px;
}
.layanan-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}
.layanan-card{
    background:#fff;
    border-radius:12px;
    padding:25px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    transition:.3s;
}
.layanan-card:hover{
    transform:translateY(-5px);
}
.foto{
    width:130px;
    height:130px;
    object-fit:cover;
    border-radius:50%;
    margin-bottom:15px;
}
.jabatan{
    display:block;
    font-size:14px;
    color:#888;
    margin-bottom:10px;
}
.deskripsi{
    font-size:14px;
    color:#444;
    margin-bottom:15px;
}
.kontak a{
    display:inline-block;
    margin:0 6px;
    font-size:20px;
    text-decoration:none;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/layanan.blade.php ENDPATH**/ ?>