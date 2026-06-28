<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Beranda - Peternakan Pak Yadi<?= $this->endSection() ?>

<?= $this->section('content') ?>

<section class="position-relative text-center text-white overflow-hidden" style="min-height: 85vh; display: flex; align-items: center;">

    <div id="heroCarousel" class="carousel slide carousel-fade position-absolute top-0 start-0 w-100 h-100" data-bs-ride="carousel" data-bs-interval="4500" style="z-index: 0;">
        <div class="carousel-inner h-100">
            <div class="carousel-item active h-100">
                <img src="<?= base_url('uploads/slider1.jpg') ?>" class="d-block w-100 h-100" alt="Sapi Limousin" style="object-fit: cover;">
            </div>
            <div class="carousel-item h-100">
                <img src="<?= base_url('uploads/slider2.jpg') ?>" class="d-block w-100 h-100" alt="Kandang Bersih" style="object-fit: cover;">
            </div>
            <div class="carousel-item h-100">
                <img src="<?= base_url('uploads/slider3.jpg') ?>" class="d-block w-100 h-100" alt="Stok Sapi" style="object-fit: cover;">
            </div>
        </div>
    </div>

    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.35); z-index: 1;"></div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="z-index: 10;">
        <span class="carousel-control-prev-icon p-3 rounded-circle bg-dark bg-opacity-25" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="z-index: 10;">
        <span class="carousel-control-next-icon p-3 rounded-circle bg-dark bg-opacity-25" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

    <div class="container position-relative" style="z-index: 2;" data-aos="fade-up" data-aos-duration="1200">
        <div class="glass-pure p-4 p-md-5 rounded-4 d-inline-block shadow-2xl">
            <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill fs-7 fw-bold shadow-sm border border-light border-opacity-25">
                <i class="bi bi-geo-alt-fill me-1"></i> Peternakan Terpercaya Slogohimo
            </span>
            
            <h1 class="fw-bold h2 mb-3 text-white">Sapi Potong <br> <span class="text-blue-glow">Kualitas Unggulan</span></h1>
            
            <p class="lead mb-4 fs-6 text-white mx-auto" style="max-width: 650px; text-shadow: 1px 1px 6px rgba(0,0,0,0.6);">
                Menyediakan bibit dan sapi potong jenis <strong>Limousin, Simental, dan PO</strong> terbaik dengan perawatan profesional di wilayah Slogohimo.
            </p>
            
            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                <a href="<?= site_url('katalog') ?>" class="btn btn-primary px-4 py-3 fw-bold rounded-pill shadow hover-float">
                    <i class="bi bi-search me-2"></i> Lihat Katalog Sapi
                </a>
                <a href="<?= site_url('kontak') ?>" class="btn btn-success px-4 py-3 fw-bold rounded-pill shadow hover-float">
                    <i class="bi bi-whatsapp me-2"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row g-4 text-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-card p-4 h-100 border-0 rounded-4 bg-light shadow-sm">
                    <div class="icon-circle bg-primary text-white mb-3 mx-auto">
                        <i class="bi bi-award fs-2"></i>
                    </div>
                    <h3 class="fw-bold h5">Kualitas Terbaik</h3>
                    <p class="text-muted small">Sapi dirawat dengan pakan bernutrisi tinggi untuk menghasilkan daging premium.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                <div class="feature-card p-4 h-100 border-0 rounded-4 bg-light shadow-sm">
                    <div class="icon-circle bg-info text-white mb-3 mx-auto">
                        <i class="bi bi-tag fs-2"></i>
                    </div>
                    <h3 class="fw-bold h5">Harga Bersaing</h3>
                    <p class="text-muted small">Kami menawarkan harga tangan pertama langsung dari peternak tanpa perantara.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card p-4 h-100 border-0 rounded-4 bg-light shadow-sm">
                    <div class="icon-circle bg-dark text-white mb-3 mx-auto">
                        <i class="bi bi-heart-pulse fs-2"></i>
                    </div>
                    <h3 class="fw-bold h5">Kesehatan Terjamin</h3>
                    <p class="text-muted small">Kesehatan hewan dipantau rutin oleh dokter hewan untuk menjamin sapi bebas penyakit.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="container py-5">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
            <div class="position-relative">
                <div class="bg-primary position-absolute top-0 start-0 w-100 h-100 rounded-4" style="transform: rotate(-3deg); z-index: -1; opacity: 0.1;"></div>
                <img src="<?= base_url('uploads/profil.jpeg') ?>" class="img-fluid rounded-4 shadow-lg w-100" alt="Profil Peternakan Pak Yadi">
            </div>
        </div>
        
        <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
            <div class="d-inline-block text-primary px-3 py-1 rounded-pill fw-bold mb-3 border border-primary border-opacity-50 fs-8 uppercase">Tentang Kami</div>
            <h2 class="fw-bold mb-3">Selamat Datang di <br><span class="text-primary">Peternakan Pak Yadi</span></h2>
            <p class="text-muted mb-4">Berlokasi di Kecamatan Slogohimo, Kabupaten Wonogiri, kami berkomitmen menyediakan sapi potong berkualitas tinggi yang amanah dan terpercaya bagi masyarakat.</p>
            <a href="<?= site_url('profil') ?>" class="btn btn-outline-dark px-4 py-2 rounded-pill shadow-sm hover-float">
                Baca Profil Lengkap <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</main>

<style>
    /* Glassmorphism Murni (Blur Bening) */
    .glass-pure {
        background: rgba(255, 255, 255, 0.07);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .text-blue-glow {
        color: #74c0fc;
        text-shadow: 0 0 10px rgba(116, 192, 252, 0.3);
    }

    /* Animasi Hover Interaktif */
    .feature-card {
        transition: all 0.4s ease;
        cursor: default;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        background-color: #ffffff !important;
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1) !important;
    }

    .icon-circle {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: transform 0.3s ease;
    }

    .feature-card:hover .icon-circle {
        transform: scale(1.1) rotate(10deg);
    }

    .hover-float:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.2) !important;
    }

    .fs-7 { font-size: 0.85rem; }
    .fs-8 { font-size: 0.75rem; letter-spacing: 1px; }
</style>

<?= $this->endSection() ?>