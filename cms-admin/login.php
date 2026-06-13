<?php
session_start();
// Jika sudah login, langsung lempar ke index.php (Mekanisme Guest Middleware) [cite: 134, 136]
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); }
        .card-header { background-color: #ffffff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; padding: 24px 32px 0; }
        .card-body { padding: 24px 32px 32px; }
        .btn-primary { background-color: #3b5bdb; border-color: #3b5bdb; }
        .btn-primary:hover { background-color: #2f4ac0; border-color: #2f4ac0; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center">
                    <h5 class="mb-1 fw-semibold">Aplikasi Blog</h5>
                    <p class="text-muted small mb-3">Masukkan kredensial untuk melanjutkan</p>
                </div>
                <div class="card-body">
                    
                    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') : ?>
                        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                            Username atau password salah.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'logout') : ?>
                        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                            Anda berhasil keluar.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="proses_login.php" method="POST">
                        <div class="mb-3">
                            <label for="user_name" class="form-label small fw-medium">Username</label>
                            <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Masukkan username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label small fw-medium">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>