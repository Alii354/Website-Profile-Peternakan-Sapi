<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Profil<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    /* 1. Header Gradient & Animasi Blob (NUANSA BIRU) */
    .profile-header {
        position: relative;
        /* Ganti gradasi hijau menjadi Biru Royal ke Biru Gelap */
        background: linear-gradient(135deg, #0d6efd 0%, #052c65 100%);
        color: white;
        overflow: hidden;
    }
    .header-blob {
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
        animation: blobMove 20s infinite alternate linear;
        z-index: 0;
        pointer-events: none;
    }
    .header-blob:nth-child(1) { top: -200px; left: -200px; }
    .header-blob:nth-child(2) { bottom: -200px; right: -200px; animation-duration: 15s; animation-direction: alternate-reverse; }
    
    @keyframes blobMove {
        0% { transform: translate(0, 0) rotate(0deg); }
        100% { transform: translate(50px, 50px) rotate(20deg); }
    }

    /* 2. Kartu Modern */
    .feature-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
        position: relative;
    }
    /* Efek Hover: Glow Biru */
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.2) !important;
    }

    /* Gaya Khusus Card Misi (Gradient Biru) */
    .card-accent {
        background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
        color: white;
    }
    .card-accent .text-muted { color: rgba(255,255,255,0.8) !important; }

    /* 3. Dekorasi & Utilitas */
    .img-rounded-custom {
        border-radius: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        transition: transform 0.4s ease;
    }
    .img-hover-zoom:hover img {
        transform: scale(1.02);
    }

    .ls-1 { letter-spacing: 1px; }
    .uppercase { text-transform: uppercase; }
    
    .stat-item h3 { font-size: 2.5rem; }
    
    /* Ganti warna text-success jadi primary (biru) */
    .text-primary-custom { color: #0d6efd !important; }
    .bg-primary-subtle-custom { background-color: #cfe2ff !important; color: #084298 !important; }
</style>

<section class="profile-header py-5 text-center border-bottom shadow-sm">
    <div class="header-blob"></div>
    <div class="header-blob"></div>

    <div class="container position-relative" style="z-index: 1;" data-aos="fade-down">
        <span class="badge border border-white px-3 py-2 rounded-pill fs-7 fw-bold mb-3 uppercase ls-1 shadow-sm" style="background: rgba(255,255,255,0.2);">Tentang Kami</span>
        <h1 class="fw-bold h2 mb-3 text-white">Profil Peternakan</h1>
        <p class="text-white opacity-90 mx-auto mb-0 lead" style="max-width: 600px; font-size: 1rem;">
            Mengenal lebih dekat perjalanan dan komitmen Peternakan Pak Yadi dalam menyediakan ternak berkualitas.
        </p>
    </div>
</section>

<main class="container py-5">
    
    <div class="row align-items-center mb-5 g-5">
        <div class="col-lg-5" data-aos="fade-right">
            <div class="position-relative img-hover-zoom">
                <div class="bg-primary position-absolute top-0 start-0 w-100 h-100 rounded-4 opacity-10" style="transform: rotate(-3deg) scale(1.05); z-index: -1;"></div>
                <img src="/uploads/sejarah.jpg" class="img-fluid img-rounded-custom w-100" alt="Sejarah Peternakan">
            </div>
        </div>
        <div class="col-lg-7 ps-lg-5" data-aos="fade-left">
            <h3 class="fw-bold mb-3 text-primary-custom">Sejarah Berdiri</h3>
            <p class="text-muted mb-3" style="line-height: 1.6;">
                Peternakan Pak Yadi didirikan dengan semangat sederhana: menyediakan bibit dan sapi potong berkualitas tinggi bagi masyarakat Slogohimo.
            </p>
            <p class="text-secondary" style="line-height: 1.6;">
                Berawal dari usaha skala rumahan, kami terus berkembang berkat kepercayaan pelanggan. Lokasi kami yang strategis mendukung pertumbuhan ternak yang sehat melalui akses pakan alami yang melimpah.
            </p>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="feature-card bg-white p-4 p-lg-5 position-relative">
                <div class="bg-primary position-absolute top-0 end-0 p-5 rounded-circle opacity-10" style="margin-right: -40px; margin-top: -40px;"></div>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-primary-subtle-custom p-3 rounded-circle me-3">
                        <i class="bi bi-eye fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-0">Visi Kami</h4>
                </div>
                
                <p class="text-muted mb-0">
                    Menjadi pemasok sapi potong terpercaya di Wonogiri dengan kualitas ternak prima dan pelayanan yang jujur.
                </p>
            </div>
        </div>

        <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-card card-accent p-4 p-lg-5 position-relative">
                <div class="bg-white position-absolute top-0 end-0 p-5 rounded-circle opacity-10" style="margin-right: -40px; margin-top: -40px;"></div>
                
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle me-3 text-white">
                        <i class="bi bi-bullseye fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-0 text-white">Misi Kami</h4>
                </div>

                <ul class="list-unstyled mb-0 opacity-90">
                    <li class="mb-2 d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1"></i> 
                        <span>Menyediakan sapi unggulan (Limousin, Simental, PO).</span>
                    </li>
                    <li class="mb-2 d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1"></i> 
                        <span>Memastikan nutrisi pakan ternak terbaik.</span>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1"></i> 
                        <span>Membangun kepercayaan jangka panjang.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row text-center mt-5 pt-4 g-4" data-aos="zoom-in">
        <div class="col-4 stat-item">
            <h3 class="fw-bold text-primary-custom mb-1">50+</h3>
            <p class="text-muted small uppercase ls-1">Ekor Terjual</p>
        </div>
        <div class="col-4 stat-item">
            <h3 class="fw-bold text-primary-custom mb-1">10+</h3>
            <p class="text-muted small uppercase ls-1">Tahun Pengalaman</p>
        </div>
        <div class="col-4 stat-item">
            <h3 class="fw-bold text-primary-custom mb-1">100%</h3>
            <p class="text-muted small uppercase ls-1">Pelanggan Puas</p>
        </div>
    </div>

</main>

<script>
    AOS.init({
        once: true,
        duration: 800,
    });
</script>

<?= $this->endSection() ?>