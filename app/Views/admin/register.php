<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Admin - Peternakan Pak Yadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #198754;
            --dark-green: #146c43;
        }
        
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }

        .register-header {
            background-color: var(--primary-green);
            padding: 40px 20px;
            text-align: center;
            color: white;
        }

        .register-header i {
            font-size: 3rem;
            margin-bottom: 10px;
            display: block;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1);
        }

        .btn-register {
            background-color: var(--primary-green);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
        }

        .btn-register:hover {
            background-color: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
            color: white;
        }

        .back-link {
            text-decoration: none;
            color: #6c757d;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--primary-green);
        }

        .ls-1 { letter-spacing: 1px; }
    </style>
</head>
<body>

    <div class="container p-3">
        <div class="register-card bg-white mx-auto" data-aos="fade-up" data-aos-duration="1000">
            <div class="register-header">
                <i class="bi bi-person-plus-fill"></i>
                <h3 class="fw-bold mb-0">Tambah Admin</h3>
                <p class="small opacity-75 mb-0">Daftarkan pengelola baru</p>
            </div>

            <div class="card-body p-4 p-md-5">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 rounded-3 small mb-4" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('admin/login/save_register') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label small fw-bold text-muted text-uppercase ls-1" style="font-size: 0.7rem;">Username Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Buat username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-bold text-muted text-uppercase ls-1" style="font-size: 0.7rem;">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Buat password" required>
                        </div>
                        <div class="form-text" style="font-size: 0.75rem;">Gunakan kombinasi huruf dan angka agar aman.</div>
                    </div>

                    <button type="submit" class="btn btn-register w-100 shadow-sm mb-4">
                        <i class="bi bi-check-circle me-2"></i> Simpan Admin Baru
                    </button>

                    <div class="text-center">
                        <a href="<?= site_url('admin/login') ?>" class="back-link">
                            <i class="bi bi-arrow-left me-1"></i> Batal dan Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small" data-aos="fade-up" data-aos-delay="400">
            &copy; 2025 Peternakan Pak Yadi. Dibuat dengan metode <strong>Prototyping</strong> oleh Ali Imron.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });
    </script>
</body>
</html>