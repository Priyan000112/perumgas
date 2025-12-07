

<?php $__env->startSection('title', 'Berita & Pengumuman'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h1 class="mb-4">Berita & Pengumuman</h1>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <?php if($item->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" class="card-img-top" alt="<?php echo e($item->judul); ?>">
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-<?php echo e($item->kategori == 'pengumuman' ? 'warning' : 'info'); ?>">
                        <?php echo e(ucfirst($item->kategori)); ?>

                    </span>
                    <h5 class="card-title mt-2"><?php echo e($item->judul); ?></h5>
                    <p class="text-muted small">
                        <i class="fas fa-calendar-alt"></i> <?php echo e($item->created_at->format('d M Y')); ?>

                    </p>
                    <p class="card-text"><?php echo e(Str::limit(strip_tags($item->konten), 150)); ?></p>
                    <a href="<?php echo e(route('berita.show', $item->slug)); ?>" class="btn btn-primary">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada berita atau pengumuman.</div>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?php echo e($berita->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/berita/index.blade.php ENDPATH**/ ?>