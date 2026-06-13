 

<?php $__env->startSection('title', 'Beranda Pengunjung'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-lg-8">
        <?php if(isset($kategori_aktif)): ?>
            <div class="alert alert-info border-0 shadow-sm mb-4">
                Menampilkan artikel dalam kategori: <b><?php echo e($kategori_aktif->nama_kategori); ?></b>
            </div>
        <?php endif; ?>

        <?php $__empty_1 = true; $__currentLoopData = $artikel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card card-custom mb-4">
                <img src="http://localhost/blog/uploads_artikel/<?php echo e($item->gambar); ?>" class="card-img-top" style="height: 320px; object-fit: cover;" alt="Gambar Artikel">
                
                <div class="card-body p-4">
                    <span class="badge badge-custom mb-3"><?php echo e($item->kategori->nama_kategori); ?></span>
                    <h2 class="h4 mb-2 fw-bold" style="color: #2c3e50;"><?php echo e($item->judul); ?></h2>
                    
                    <div class="text-muted small mb-3">
                        Oleh <span class="fw-semibold"><?php echo e($item->penulis->nama_depan); ?> <?php echo e($item->penulis->nama_belakang); ?></span> &bull; <?php echo e($item->hari_tanggal); ?>

                    </div>
                    
                    <p class="text-secondary mb-4" style="text-align: justify; line-height: 1.6;">
                        <?php echo e(Str::limit(strip_tags($item->isi), 180, '...')); ?>

                    </p>
                    
                    <a href="<?php echo e(route('blog.detail', $item->id)); ?>" class="btn btn-success btn-sm px-3 py-2 rounded-pill fw-semibold">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card card-custom p-5 text-center text-muted">
                Belum ada artikel yang diterbitkan untuk saat ini.
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="card card-custom p-4">
            <h3 class="h6 fw-bold text-uppercase border-bottom pb-2 mb-3" style="color: #2c3e50; letter-spacing: 0.05em;">Kategori Artikel</h3>
            <div class="list-group list-group-flush">
                <a href="<?php echo e(route('blog.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0 <?php echo e(!isset($kategori_aktif) ? 'text-primary fw-bold' : 'text-secondary'); ?>">
                    <span>Semua Artikel</span>
                </a>
                <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('blog.kategori', $kat->id)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 py-2 border-0 <?php echo e(isset($kategori_aktif) && $kategori_aktif->id == $kat->id ? 'text-primary fw-bold' : 'text-secondary'); ?>">
                        <span><?php echo e($kat->nama_kategori); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.publik', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-blog\resources\views/publik/index.blade.php ENDPATH**/ ?>