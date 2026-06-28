<?= $this->extend('layouts/template') ?>

<?= $this->section('title') ?>Kontak<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    /* 1. Header Gradient & Animasi Blob (BIRU) */
    .contact-header {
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

    /* 2. Kartu Kontak Modern */
    .contact-card {
        border: none;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        height: 100%;
        position: relative;
    }
    /* Efek Hover: Terangkat & Glow Biru */
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(13, 110, 253, 0.15) !important;
    }

    /* 3. CTA Box (Modern Dark) */
    .cta-box {
        background: linear-gradient(135deg, #212529 0%, #343a40 100%);
        color: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        transition: transform 0.3s ease;
    }
    .cta-box:hover {
        transform: scale(1.02);
    }

    /* 4. Icon Styles & Buttons */
    .icon-circle-sm {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.3rem;
        transition: transform 0.3s ease;
    }
    .contact-card:hover .icon-circle-sm {
        transform: scale(1.1) rotate(5deg);
    }

    /* Warna Biru Custom */
    .bg-blue { background-color: #0d6efd !important; }
    .text-blue { color: #0d6efd !important; }
    .hover-text-blue:hover { color: #0a58ca !important; }

    /* Tombol Gradasi Biru */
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

    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: scale(1.05); }

    .ls-1 { letter-spacing: 1px; }
    .uppercase { text-transform: uppercase; }
</style>

<section class="contact-header py-5 text-center border-bottom shadow-sm">
    <div class="header-blob"></div>
    <div class="header-blob"></div>

    <div class="container position-relative" style="z-index: 1;" data-aos="fade-down">
        <span class="badge border border-white px-3 py-2 rounded-pill fs-7 fw-bold mb-3 uppercase ls-1 shadow-sm" style="background: rgba(255,255,255,0.2);">Hubungi Kami</span>
        <h1 class="fw-bold h2 mb-3 text-white">Informasi Kontak</h1>
        <p class="text-white opacity-90 mx-auto mb-0 lead" style="max-width: 600px; font-size: 1rem;">
            Kami siap membantu Anda menemukan sapi kualitas terbaik. Silakan hubungi kami atau kunjungi lokasi kami.
        </p>
    </div>
</section>

<main class="container py-5">
    <div class="row g-4 mb-4 justify-content-center">
        
        <div class="col-lg-5" data-aos="fade-right">
            <div class="contact-card p-4 p-lg-5">
                <h4 class="fw-bold mb-4 text-blue">Detail Kontak</h4>
                
                <div class="d-flex mb-4 align-items-center">
                    <div class="icon-circle-sm bg-blue text-white me-3 shadow-sm">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small uppercase ls-1">Pemilik</p>
                        <p class="fw-bold mb-0 text-dark">Bapak Yadi / Jesa Dini N.A</p>
                    </div>
                </div>

                <div class="d-flex mb-4 align-items-center">
                    <div class="icon-circle-sm bg-blue text-white me-3 shadow-sm">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small uppercase ls-1">Alamat</p>
                        <p class="fw-bold mb-0 small text-dark">Bondalem, Slogohimo, Wonogiri, Jawa Tengah</p>
                    </div>
                </div>

                <div class="d-flex mb-4 align-items-center">
                    <div class="icon-circle-sm bg-blue text-white me-3 shadow-sm">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small uppercase ls-1">WhatsApp</p>
                        <a href="https://wa.me/6281271550331" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-bold text-dark hover-text-blue">
                            0812-7155-0331 <i class="bi bi-box-arrow-up-right small ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="d-flex align-items-center">
                    <div class="icon-circle-sm bg-blue text-white me-3 shadow-sm">
                        <i class="bi bi-envelope-fill"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 small uppercase ls-1">Email</p>
                        <a href="mailto:info@pakyadi.com" class="text-decoration-none fw-bold text-dark hover-text-blue">info@pakyadi.com</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6" data-aos="fade-left">
            <div class="contact-card p-0">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d587.5747613054468!2d111.17545080343837!3d-7.819846725756727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7987e15d853429%3A0x9175ba745ba3fa1c!2sKandang%20Sapi%20Pak%20Yadi!5e0!3m2!1sid!2sid!4v1767732433752!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0; min-height: 350px;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    <div class="text-center mt-5" data-aos="zoom-in">
        <div class="cta-box p-4 p-md-5">
            <i class="bi bi-shop-window display-4 mb-3 d-block text-blue"></i>
            <h4 class="fw-bold mb-2">Kunjungi Kandang Kami</h4>
            <p class="small opacity-75 mb-4 mx-auto" style="max-width: 500px;">
                Ingin melihat langsung kondisi sapi? Silakan buat janji temu sekarang untuk mendapatkan pelayanan terbaik.
            </p>
            <a href="https://wa.me/6281271550331" target="_blank" rel="noopener noreferrer" class="btn btn-gradient-blue px-5 py-3 fw-bold rounded-pill shadow-sm hover-scale">
                <i class="bi bi-calendar-check me-2"></i> Buat Janji Temu
            </a>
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