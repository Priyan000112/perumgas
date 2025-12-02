

<?php $__env->startSection('title', $berita->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('berita.index')); ?>">Berita</a></li>
                    <li class="breadcrumb-item active"><?php echo e($berita->judul); ?></li>
                </ol>
            </nav>

            <span class="badge bg-<?php echo e($berita->kategori == 'pengumuman' ? 'warning' : 'info'); ?>">
                <?php echo e(ucfirst($berita->kategori)); ?>

            </span>
            <h1 class="mt-2"><?php echo e($berita->judul); ?></h1>
            <p class="text-muted">
                <i class="fas fa-calendar-alt"></i> <?php echo e($berita->created_at->format('d M Y, H:i')); ?>

                <i class="fas fa-user ms-3"></i> <?php echo e($berita->creator->name); ?>

            </p>

            <?php if($berita->gambar): ?>
                <img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" class="img-fluid rounded mb-4" alt="<?php echo e($berita->judul); ?>">
            <?php endif; ?>

            <div class="content">
                <?php echo nl2br(e($berita->konten)); ?>

            </div>

            <div class="mt-4">
                <a href="<?php echo e(route('berita.index')); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/berita/show.blade.php ENDPATH**/ ?>