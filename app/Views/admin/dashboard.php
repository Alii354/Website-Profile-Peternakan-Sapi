<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Peternakan Pak Yadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #198754;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-admin {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .nav-link-admin {
            color: #555;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s;
        }
        .nav-link-admin:hover, .nav-link-admin.active {
            color: var(--primary-green);
        }
        .admin-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
        }
        .admin-card:hover {
            transform: translateY(-5px);
        }
        .icon-box {
            width: 50px;
            height: 50px;
            background-color: rgba(25, 135, 84, 0.1);
            color: var(--primary-green);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        footer {
            font-size: 0.85rem;
            color: #888;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-admin sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="#">
                <i class="bi bi-shield-lock-fill me-2"></i>Admin Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-admin active" href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-admin" href="<?= site_url('admin/sapi') ?>">Kelola Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-admin" href="<?= site_url('admin/galeri') ?>">Kelola Galeri</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-danger btn-sm rounded-pill px-3" href="<?= site_url('admin/logout') ?>">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row mb-5" data-aos="fade-down">
            <div class="col-12 text-center text-lg-start">
                <span class="badge bg-success-subtle text-success mb-2 px-3 py-2 rounded-pill shadow-sm">Selamat Datang</span>
                <h2 class="fw-bold">Halo, <?= esc(session()->get('admin_username')) ?>!</h2>
                <p class="text-muted">Kelola konten website Peternakan Pak Yadi dengan mudah dan cepat melalui panel ini.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card admin-card shadow-sm h-100 p-3">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="bi bi-list-check"></i>
                        </div>
                        <h5 class="fw-bold">Manajemen Katalog</h5>
                        <p class="text-muted small">Tambah, ubah, atau hapus data sapi (Limousin, Simental, dll) di halaman katalog.</p>
                        <a href="<?= site_url('admin/sapi') ?>" class="btn btn-success btn-sm rounded-pill px-4">Buka Katalog</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card admin-card shadow-sm h-100 p-3">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="bi bi-images"></i>
                        </div>
                        <h5 class="fw-bold">Manajemen Galeri</h5>
                        <p class="text-muted small">Update foto-foto kegiatan peternakan dan fasilitas kandang untuk pengunjung.</p>
                        <a href="<?= site_url('admin/galeri') ?>" class="btn btn-success btn-sm rounded-pill px-4">Buka Galeri</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card admin-card shadow-sm h-100 p-3">
                    <div class="card-body">
                        <div class="icon-box">
                            <i class="bi bi-gear"></i>
                        </div>
                        <h5 class="fw-bold">Lihat Website</h5>
                        <p class="text-muted small">Lihat tampilan depan website untuk memastikan perubahan sudah sesuai.</p>
                        <a href="<?= site_url('/') ?>" target="_blank" class="btn btn-outline-success btn-sm rounded-pill px-4">Kunjungi Web</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-5">
        <div class="container border-top pt-4">
            <p>&copy; 2025 Peternakan Pak Yadi. Dibuat dengan metode Prototyping oleh Ali Imron.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>