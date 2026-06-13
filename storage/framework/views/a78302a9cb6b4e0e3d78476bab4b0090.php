<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - Blog Publik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4f8; color: #333333; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-custom { background-color: #1a252f; padding: 20px 0; }
        .navbar-brand-title { color: #ffffff; font-size: 24px; font-weight: 700; margin: 0; }
        .navbar-brand-sub { color: #95a5a6; font-size: 13px; margin: 5px 0 0 0; }
        .nav-link-custom { color: #ecf0f1; text-decoration: none; margin-left: 20px; font-size: 14px; }
        .nav-link-custom:hover { color: #3498db; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; background: #ffffff; }
        .badge-custom { background-color: #3498db; color: white; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
        footer { background-color: #1a252f; color: #7f8c8d; text-align: center; padding: 20px; font-size: 13px; margin-top: 50px; }
    </style>
</head>
<body>

    <nav class="navbar-custom shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <h1 class="navbar-brand-title">Blog Kami</h1>
                <p class="navbar-brand-sub">Artikel terbaru seputar teknologi dan pemrograman</p>
            </div>
            <div class="d-none d-md-block">
                <a href="<?php echo e(route('blog.index')); ?>" class="nav-link-custom">Beranda</a>
                <a href="#" class="nav-link-custom">Artikel</a>
                <a href="#" class="nav-link-custom">Kategori</a>
                <a href="#" class="nav-link-custom">Tentang</a>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <footer>
        <div class="container">
            &copy; 2026 Blog Kami. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\aplikasi-blog\resources\views/layouts/publik.blade.php ENDPATH**/ ?>