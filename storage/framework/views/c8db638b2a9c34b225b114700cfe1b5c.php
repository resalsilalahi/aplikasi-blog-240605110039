

<?php $__env->startSection('title', $artikel->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-custom p-4 p-md-5">
            <nav aria-label="breadcrumb" class="small mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('blog.index')); ?>" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($artikel->kategori->nama_kategori); ?></li>
                </ol>
            </nav>

            <h1 class="h2 fw-bold mb-3" style="color: #2c3e50;"><?php echo e($artikel->judul); ?></h1>
            
            <div class="text-muted small mb-4 pb-3 border-bottom d-flex align-items-center gap-2">
                Oleh <b class="text-dark"><?php echo e($artikel->penulis->nama_depan); ?> <?php echo e($artikel->penulis->nama_belakang); ?></b> &bull; <?php echo e($artikel->hari_tanggal); ?>

            </div>

            <img src="http://localhost/blog/uploads_artikel/<?php echo e($artikel->gambar); ?>" class="img-fluid rounded-4 mb-4 shadow-sm" style="width: 100%; max-height: 400px; object-fit: cover;" alt="Gambar Artikel">

            <div class="text-secondary" style="line-height: 1.8; font-size: 15px; text-align: justify;">
                <?php echo nl2br(e($artikel->isi)); ?>

            </div>
            
            <div class="mt-5 pt-3 border-top">
                <a href="<?php echo e(route('blog.index')); ?>" class="text-decoration-none fw-bold text-success">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-custom p-4">
            <h3 class="h6 fw-bold text-uppercase border-bottom pb-2 mb-3" style="color: #2c3e50; letter-spacing: 0.05em;">Artikel Terkait</h3>
            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $artikel_terkait; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $terkait): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('blog.detail', $terkait->id)); ?>" class="list-group-item list-group-item-action px-0 py-3 border-bottom text-secondary">
                        <div class="fw-semibold text-dark small mb-1" style="line-height: 1.4;"><?php echo e($terkait->judul); ?></div>
                        <span style="font-size: 11px;"><?php echo e($terkait->hari_tanggal); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-muted small italic my-2">Tidak ada artikel terkait dalam kategori ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.publik', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-blog\resources\views/publik/detail.blade.php ENDPATH**/ ?>