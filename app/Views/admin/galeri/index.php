<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root { --primary-green: #198754; --dark-green: #146c43; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-admin { background-color: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .nav-link-admin { color: #555; font-weight: 500; padding: 0.5rem 1rem !important; transition: all 0.3s; }
        .nav-link-admin:hover, .nav-link-admin.active { color: var(--primary-green); }
        .gallery-item { transition: transform 0.3s ease, box-shadow 0.3s ease; border: none; border-radius: 15px; overflow: hidden; }
        .gallery-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .img-container { height: 200px; overflow: hidden; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        .btn-hapus { border-radius: 8px; transition: all 0.3s; }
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
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin" href="<?= site_url('admin/sapi') ?>">Kelola Katalog</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-admin active" href="<?= site_url('admin/galeri') ?>">Kelola Galeri</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-outline-danger btn-sm rounded-pill px-3" href="<?= site_url('admin/logout') ?>"><i class="bi bi-box-arrow-right me-1"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row mb-4 align-items-center" data-aos="fade-down">
            <div class="col-md-6 text-center text-md-start">
                <h2 class="fw-bold mb-1">Kelola Galeri Foto</h2>
                <p class="text-muted small">Update dokumentasi dan foto fasilitas peternakan.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <a href="<?= site_url('admin/galeri/create') ?>" class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Gambar Baru
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if (empty($gambar)): ?>
                <div class="col-12 text-center py-5" data-aos="zoom-in">
                    <div class="bg-white p-5 rounded-4 shadow-sm border">
                        <i class="bi bi-image text-muted display-1 mb-3"></i>
                        <p class="text-muted fs-5">Belum ada gambar di galeri saat ini.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($gambar as $index => $item): ?>
                <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                    <div class="card gallery-item shadow-sm h-100">
                        <div class="img-container">
                            <img src="<?= base_url('uploads/' . $item['gambar']) ?>" alt="<?= esc($item['judul']) ?>">
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-dark mb-3 text-truncate"><?= esc($item['judul']) ?></h6>
                            <form action="<?= site_url('admin/galeri/delete/' . $item['id']) ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm w-100 btn-hapus shadow-sm">
                                    <i class="bi bi-trash3 me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer class="text-center py-5">
        <div class="container border-top pt-4">
            <p class="text-muted small">© 2026 Peternakan Pak Yadi Slogohimo Wonogiri</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init({ duration: 800, once: true }); </script>
</body>
</html>