<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Katalog Sapi - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #198754;
            --dark-green: #146c43;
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
        .card-table {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .table thead {
            background-color: var(--primary-green);
            color: white;
        }
        .img-thumbnail-custom {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .btn-action {
            padding: 0.4rem 0.6rem;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        /* Style khusus untuk baris yang disembunyikan */
        .row-hidden {
            background-color: #f8f9fa;
        }
        .row-hidden td {
            color: #adb5bd !important;
        }
        .row-hidden img {
            opacity: 0.5;
            filter: grayscale(100%);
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
                        <a class="nav-link nav-link-admin" href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-admin active" href="<?= site_url('admin/sapi') ?>">Kelola Katalog</a>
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
        <?php if (session()->getFlashdata('message')) : ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('message') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
            <div>
                <h2 class="fw-bold mb-1">Kelola Katalog Sapi</h2>
                <p class="text-muted small mb-0">Atur visibilitas dan ketersediaan stok sapi.</p>
            </div>
            <a href="<?= site_url('admin/sapi/create') ?>" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Sapi Baru
            </a>
        </div>

        <div class="card card-table shadow-sm" data-aos="fade-up" data-aos-delay="100">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Gambar</th>
                                <th>Info Sapi</th> <th>Harga (Rp)</th>
                                <th class="text-center">Status</th> <th class="text-center pe-4" style="min-width: 160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($sapi as $item): ?>
                            <tr class="<?= ($item['visibilitas'] == 0) ? 'row-hidden' : '' ?>">
                                
                                <td class="ps-4 fw-bold text-muted"><?= $i++ ?></td>
                                
                                <td>
                                    <img src="<?= base_url('uploads/' . $item['gambar']) ?>" class="img-thumbnail-custom shadow-sm" alt="<?= esc($item['jenis_sapi']) ?>">
                                </td>
                                
                                <td>
                                    <div class="fw-bold text-dark fs-6"><?= esc($item['jenis_sapi']) ?></div>
                                    <div class="small text-muted">
                                        <i class="bi bi-calendar-event me-1"></i><?= esc($item['usia']) ?> Bln &nbsp;|&nbsp; 
                                        <i class="bi bi-speedometer2 me-1"></i><?= esc($item['bobot']) ?> Kg
                                    </div>
                                </td>
                                
                                <td class="text-success fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                
                                <td class="text-center">
                                    <?php if($item['status_tersedia'] == 1): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill mb-1">Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill mb-1">Terjual</span>
                                    <?php endif; ?>
                                    
                                    <br>

                                    <?php if($item['visibilitas'] == 1): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.65rem;">Publik</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill" style="font-size: 0.65rem;">Draft / Hidden</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        
                                        <a href="<?= site_url('admin/sapi/edit/' . $item['id']) ?>" class="btn btn-warning btn-action text-white shadow-sm" title="Edit Detail">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        
                                        <form action="<?= site_url('admin/sapi/toggle_status/' . $item['id']) ?>" method="POST" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <?php if($item['status_tersedia'] == 1): ?>
                                                <button type="submit" class="btn btn-outline-danger btn-action shadow-sm" title="Tandai Sudah Terjual" onclick="return confirm('Tandai sapi ini sebagai TERJUAL?')">
                                                    <i class="bi bi-cart-x"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-outline-success btn-action shadow-sm" title="Kembalikan ke Stok Tersedia" onclick="return confirm('Kembalikan sapi ini ke stok TERSEDIA?')">
                                                    <i class="bi bi-cart-check"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                        <form action="<?= site_url('admin/sapi/toggle_visibilitas/' . $item['id']) ?>" method="POST" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <?php if($item['visibilitas'] == 1): ?>
                                                <button type="submit" class="btn btn-secondary btn-action shadow-sm" title="Sembunyikan dari Website" onclick="return confirm('Sembunyikan sapi ini dari website publik?')">
                                                    <i class="bi bi-eye-slash"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" class="btn btn-info btn-action text-white shadow-sm" title="Tampilkan di Website" onclick="return confirm('Tampilkan kembali sapi ini di website?')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            <?php endif; ?>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>

                            <?php if (empty($sapi)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                    <p>Belum ada data sapi tersedia.</p>
                                    <a href="<?= site_url('admin/sapi/create') ?>" class="btn btn-sm btn-success">Tambah Data Sekarang</a>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-5">
        <div class="container border-top pt-4 text-muted small">
            <p>© 2026 Peternakan Pak Yadi Slogohimo Wonogiri</p>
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