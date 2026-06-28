<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Katalog Sapi<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    /* 1. Header Gradient & Animasi Blob (BIRU) */
    .katalog-header {
        position: relative;
        /* Gradasi Biru Royal */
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

    /* 2. Kartu Sapi Modern */
    .cow-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
    }
    /* Efek Hover: Terangkat & Glow Biru */
    .cow-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.2) !important;
    }

    /* Wrapper Gambar untuk efek Zoom */
    .img-wrapper {
        overflow: hidden;
        position: relative;
        height: 180px;
        border-radius: 20px 20px 0 0;
    }
    .cow-card img {
        transition: transform 0.6s ease;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .cow-card:hover img {
        transform: scale(1.1);
    }

    /* 3. Badge Status Modern (Nuansa Biru) */
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 6px 15px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        z-index: 2;
        backdrop-filter: blur(5px);
    }
    /* Ganti Hijau dengan Biru untuk status Tersedia */
    .badge-tersedia {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        color: white;
    }
    .badge-terjual {
        background: linear-gradient(45deg, #dc3545, #fd7e14);
        color: white;
    }

    /* 4. Tipografi & Tombol */
    .price-tag {
        color: #0d6efd; /* Biru */
        font-weight: 800;
        font-size: 1.2rem;
    }
    .btn-gradient-blue {
        background: linear-gradient(to right, #0d6efd, #0a58ca);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }
    .btn-gradient-blue:hover {
        background: linear-gradient(to right, #0a58ca, #0d6efd);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
        color: white;
    }

    .ls-1 { letter-spacing: 1px; }
    .uppercase { text-transform: uppercase; }
    
    /* Warna Ikon Custom */
    .text-blue { color: #0d6efd !important; }
</style>

<section class="katalog-header py-5 text-center border-bottom shadow-sm">
    <div class="header-blob"></div>
    <div class="header-blob"></div>

    <div class="container position-relative" style="z-index: 1;" data-aos="fade-down">
        <span class="badge border border-white px-3 py-2 rounded-pill fs-7 fw-bold mb-3 uppercase ls-1 shadow-sm" style="background: rgba(255,255,255,0.2);">Katalog Pilihan</span>
        <h1 class="fw-bold h2 mb-3 text-white">Daftar Sapi Tersedia</h1>
        <p class="text-white opacity-90 mx-auto mb-0 lead" style="max-width: 600px; font-size: 1rem;">
            Pilihan bibit dan sapi potong terbaik dengan kualitas kesehatan terjamin dari Peternakan Pak Yadi.
        </p>
    </div>
</section>

<main class="container py-5">
    <div class="row g-4">
        <?php foreach ($sapi as $key => $item): ?>
        
        <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $key * 100 ?>">
            <div class="card cow-card h-100 <?= ($item['status_tersedia'] == 0) ? 'opacity-75' : '' ?>">
                
                <div class="img-wrapper">
                    <img src="<?= base_url('uploads/' . $item['gambar']) ?>" alt="<?= esc($item['jenis_sapi']) ?>" style="<?= ($item['status_tersedia'] == 0) ? 'filter: grayscale(100%);' : '' ?>">
                    
                    <?php if($item['status_tersedia'] == 1): ?>
                        <div class="status-badge badge-tersedia">
                            <i class="bi bi-check-circle-fill me-1"></i> Tersedia
                        </div>
                    <?php else: ?>
                        <div class="status-badge badge-terjual">
                            <i class="bi bi-x-circle-fill me-1"></i> Terjual
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="card-title fw-bold mb-2 text-dark fs-6 text-uppercase ls-1"><?= esc($item['jenis_sapi']) ?></h5>
                    
                    <p class="card-text text-muted mb-3 flex-grow-1" style="font-size: 0.85rem; line-height: 1.5; min-height: 3em;">
                        <?php 
                            $deskripsi = esc($item['deskripsi']);
                            echo (strlen($deskripsi) > 70) ? substr($deskripsi, 0, 70) . '...' : $deskripsi;
                        ?>
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center bg-light rounded-3 p-2 mb-3 small">
                        <div class="d-flex align-items-center text-secondary">
                            <i class="bi bi-calendar-week-fill text-blue me-2"></i>
                            <span><?= $item['usia'] ?> Bln</span>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div class="d-flex align-items-center text-secondary">
                            <i class="bi bi-speedometer2 text-blue me-2"></i>
                            <span><?= $item['bobot'] ?> Kg</span>
                        </div>
                    </div>
                    
                    <div class="text-center mt-auto border-top pt-3">
                        <p class="text-muted mb-0 small uppercase ls-1" style="font-size: 0.7rem;">Harga Penawaran</p>
                        <h5 class="price-tag mb-3">Rp <?= number_format($item['harga'], 0, ',', '.') ?></h5>

                        <?php if($item['status_tersedia'] == 1): ?>
                            <a href="https://wa.me/6281271550331?text=Halo%20Peternakan%20Pak%20Yadi,%20saya%20tertarik%20dengan%20sapi%20<?= urlencode($item['jenis_sapi']) ?>" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="btn btn-gradient-green w-100 rounded-pill shadow-sm py-2 fw-bold text-white small">
                                <i class="bi bi-whatsapp me-1 fs-6"></i> Pesan Sekarang
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100 rounded-pill shadow-sm py-2 fw-bold small" disabled style="cursor: not-allowed;">
                                <i class="bi bi-cart-x me-1"></i> Stok Habis
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($sapi)): ?>
            <div class="col-12 text-center py-5" data-aos="fade-up">
                <div class="bg-white border-0 rounded-4 shadow-sm p-5 position-relative overflow-hidden">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary opacity-10"></div>
                    
                    <i class="bi bi-box2-heart display-1 text-primary mb-3 d-block"></i>
                    <h4 class="fw-bold text-dark">Stok Belum Tersedia</h4>
                    <p class="text-muted mb-0">Nantikan koleksi sapi terbaik kami segera. Hubungi kami untuk info lebih lanjut.</p>
                </div>
            </div>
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