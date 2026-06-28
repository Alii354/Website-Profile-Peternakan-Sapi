<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - Peternakan Pak Yadi</title>
    
    <!-- 1. Bootstrap CSS (CDN) - Untuk Layout & Responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- 2. AOS Animation CSS (CDN) - Untuk Animasi Bergerak -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- 3. Bootstrap Icons (CDN) - Untuk Ikon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- 4. Google Fonts (Poppins) - Agar Font Lebih Modern -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- 5. Custom CSS Kita (Opsional, untuk warna khusus) -->
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">

    <style>
        /* Override Font Bawaan Bootstrap dengan Poppins */
        body {
            font-family: 'Poppins', sans-serif;
        }
        /* Memberikan jarak agar navbar fixed tidak menutupi konten */
        body {
            padding-top: 70px; 
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR BOOTSTRAP -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <i class="bi bi-shop-window"></i> Peternakan Pak Yadi
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('profil') ?>">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('katalog') ?>">Katalog Sapi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('galeri') ?>">Galeri</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-success btn-sm px-3 rounded-pill fw-bold" href="<?= site_url('kontak') ?>">
                            <i class="bi bi-whatsapp"></i> Hubungi Kami
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA (Dinamis berubah sesuai halaman) -->
    <!-- Class flex-grow-1 memastikan footer selalu di bawah meski konten sedikit -->
    <div class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <p class="mb-0 small">&copy; 2026 Peternakan Pak Yadi Slogohimo Wonogiri</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- SCRIPT JAVASCRIPT -->
    
    <!-- 1. Bootstrap JS Bundle (Wajib untuk Navbar Mobile & Dropdown) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- 2. AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- 3. Inisialisasi Animasi AOS -->
    <script>
        AOS.init({
            duration: 1000, // Durasi animasi 1 detik
            once: true,     // Animasi hanya jalan sekali (tidak ulang saat scroll naik)
            offset: 100,    // Jarak trigger animasi dari bawah layar
        });
    </script>

    <!-- 4. Custom JS Kita -->
    <script src="<?= base_url('assets/script.js') ?>"></script>
</body>
</html>