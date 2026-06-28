<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Sapi - Admin Panel</title>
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
        .card-form {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .form-label {
            font-weight: 600;
            color: #444;
            font-size: 0.9rem;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1);
        }
        .btn-success {
            background-color: var(--primary-green);
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
        }
        .btn-success:hover {
            background-color: var(--dark-green);
        }
        .btn-secondary {
            border-radius: 10px;
            padding: 10px 25px;
        }
        /* Style tambahan untuk radio button yang lebih menarik */
        .form-check-input:checked {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-4" data-aos="fade-down">
                    <a href="<?= site_url('admin/sapi') ?>" class="text-decoration-none text-muted small mb-2 d-inline-block">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                    </a>
                    <h2 class="fw-bold">Tambah Data Sapi Baru</h2>
                    <p class="text-muted">Lengkapi formulir di bawah untuk menambah koleksi katalog sapi.</p>
                </div>

                <div class="card card-form" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-body p-4 p-md-5">
                        <form action="<?= site_url('admin/sapi/store') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="jenis_sapi" class="form-label">Jenis Sapi</label>
                                    <input type="text" id="jenis_sapi" name="jenis_sapi" class="form-control" placeholder="Contoh: Limousin" required>
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label for="usia" class="form-label">Usia (Bulan)</label>
                                    <input type="number" id="usia" name="usia" class="form-control" required>
                                </div>
                                <div class="col-md-3 mb-4">
                                    <label for="bobot" class="form-label">Bobot (Kg)</label>
                                    <input type="number" id="bobot" name="bobot" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="deskripsi" class="form-label">Deskripsi Sapi</label>
                                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan detail sapi..." required></textarea>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="harga" class="form-label">Harga (Rp)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">Rp</span>
                                        <input type="number" id="harga" name="harga" class="form-control border-start-0" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="gambar" class="form-label">Upload Gambar</label>
                                    <input type="file" id="gambar" name="gambar" class="form-control" required accept="image/*">
                                </div>
                            </div>

                            <div class="row mb-4 p-3 bg-light rounded-3 mx-0 border">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label d-block text-success"><i class="bi bi-box-seam me-1"></i>Status Stok</label>
                                    <div class="d-flex gap-3 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="status_tersedia" id="tersedia" value="1" checked>
                                            <label class="form-check-label fw-bold text-dark" for="tersedia">
                                                Tersedia
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="status_tersedia" id="terjual" value="0">
                                            <label class="form-check-label text-danger" for="terjual">
                                                Sudah Terjual
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label d-block text-primary"><i class="bi bi-eye me-1"></i>Visibilitas Website</label>
                                    <select class="form-select border-0 shadow-sm" name="visibilitas">
                                        <option value="1" selected>Tampilkan (Publik)</option>
                                        <option value="0">Sembunyikan (Draft)</option>
                                    </select>
                                    <div class="form-text small mt-1">Pilih 'Sembunyikan' jika data belum siap dirilis.</div>
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="<?= site_url('admin/sapi') ?>" class="btn btn-secondary px-4 me-md-2 shadow-sm">Batal</a>
                                <button type="submit" class="btn btn-success px-4 shadow-sm">
                                    <i class="bi bi-save me-2"></i>Simpan Data Sapi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-5">
        <div class="container border-top pt-4">
            <p class="text-muted small">© 2025 Peternakan Pak Yadi. Dibuat dengan metode <strong>Prototyping</strong> oleh Ali Imron.</p>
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