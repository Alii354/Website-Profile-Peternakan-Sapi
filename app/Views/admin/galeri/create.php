<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Gambar Galeri - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root { --primary-green: #198754; --dark-green: #146c43; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-admin { background-color: white !important; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .nav-link-admin { color: #555; font-weight: 500; padding: 0.5rem 1rem !important; transition: all 0.3s; }
        .nav-link-admin:hover, .nav-link-admin.active { color: var(--primary-green); }
        .card-form { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control:focus { border-color: var(--primary-green); box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1); }
        .btn-success { background-color: var(--primary-green); border: none; border-radius: 10px; padding: 10px 25px; font-weight: 600; }
        .btn-success:hover { background-color: var(--dark-green); }
        .btn-secondary { border-radius: 10px; padding: 10px 25px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-admin sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="#">
                <i class="bi bi-shield-lock-fill me-2"></i>Admin Panel
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                 </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="mb-4" data-aos="fade-down">
                    <a href="<?= site_url('admin/galeri') ?>" class="text-decoration-none text-muted small mb-2 d-inline-block">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Galeri
                    </a>
                    <h2 class="fw-bold">Tambah Gambar Baru</h2>
                    <p class="text-muted">Isi detail di bawah untuk menambah dokumentasi foto.</p>
                </div>

                <div class="card card-form" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-body p-4 p-md-5">
                        
                        <?php if(session()->has('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach(session('errors') as $error): ?>
                                        <li><?= $error ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('admin/galeri/store') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            
                            <div class="mb-4">
                                <label for="judul" class="form-label">Judul Gambar</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-type"></i></span>
                                    <input type="text" id="judul" name="judul" class="form-control border-start-0" placeholder="Contoh: Suasana Kandang" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="gambar" class="form-label">Pilih File Gambar</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-image"></i></span>
                                    <input type="file" id="gambar" name="gambar" class="form-control border-start-0" required accept="image/*">
                                </div>
                                <div class="form-text small">Format: JPG, PNG, JPEG. Max 2MB.</div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                                <a href="<?= site_url('admin/galeri') ?>" class="btn btn-secondary px-4 me-md-2">Batal</a>
                                <button type="submit" class="btn btn-success px-4 shadow-sm">
                                    <i class="bi bi-cloud-upload me-2"></i>Simpan Gambar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init({ duration: 800, once: true }); </script>
</body>
</html>