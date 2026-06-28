<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Galeri<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    /* 1. Header Gradient & Animasi Blob (BIRU) */
    .gallery-header {
        position: relative;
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

    /* 2. Kartu Galeri Modern */
    .gallery-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
        position: relative;
    }
    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.2) !important;
        z-index: 2;
    }

    /* 3. Wrapper Gambar & Zoom Effect */
    .img-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
        border-radius: 20px;
    }

    .img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .gallery-card:hover .img-wrapper img {
        transform: scale(1.1);
    }

    /* 4. Overlay Judul (Gradient Modern) */
    .gallery-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
        color: white;
        padding: 30px 15px 15px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
    }

    .gallery-card:hover .gallery-overlay {
        opacity: 1;
        transform: translateY(0);
    }

    .ls-1 { letter-spacing: 1px; }
    .uppercase { text-transform: uppercase; }
</style>

<section class="gallery-header py-5 text-center border-bottom shadow-sm">
    <div class="header-blob"></div>
    <div class="header-blob"></div>

    <div class="container position-relative" style="z-index: 1;" data-aos="fade-down">
        <span class="badge border border-white px-3 py-2 rounded-pill fs-7 fw-bold mb-3 uppercase ls-1 shadow-sm" style="background: rgba(255,255,255,0.2);">Dokumentasi</span>
        <h1 class="fw-bold h2 mb-3 text-white">Galeri Peternakan</h1>
        <p class="text-white opacity-90 mx-auto mb-0 lead" style="max-width: 600px; font-size: 1rem;">
            Dokumentasi kegiatan, koleksi sapi, dan fasilitas kandang kami secara berkala.
        </p>
    </div>
</section>

<main class="container py-5">
    <div class="row g-4">
        
        <?php if (empty($koleksi)) : ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-light shadow-sm">
                    <p class="mb-0 text-muted">Belum ada dokumentasi foto yang diunggah.</p>
                </div>
            </div>
        <?php else : ?>
            <?php foreach ($koleksi as $index => $foto) : ?>
                <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                    <div class="gallery-card shadow-sm">
                        <div class="img-wrapper">
                            <img src="<?= base_url('uploads/' . $foto['gambar']) ?>" 
                                 alt="<?= esc($foto['judul']) ?>" 
                                 onerror="this.src='https://placehold.co/400x300?text=No+Image'"
                                 loading="lazy">
                            
                            <div class="gallery-overlay d-flex align-items-end justify-content-center">
                                <span class="fw-bold text-center ls-1 small text-uppercase"><?= esc($foto['judul']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
</main>

<script>
    AOS.init({
        once: true,
        duration: 800,
    });
</script>

<?= $this->endSection() ?>