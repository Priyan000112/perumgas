

<?php $__env->startSection('title', 'Kegiatan RT/RW'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h1 class="mb-4">Kegiatan RT/RW</h1>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $kegiatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if($item->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" class="card-img-top" alt="<?php echo e($item->nama_kegiatan); ?>">
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-<?php echo e($item->status == 'akan_datang' ? 'primary' : ($item->status == 'berlangsung' ? 'success' : 'secondary')); ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $item->status))); ?>

                    </span>
                    <h5 class="card-title mt-2"><?php echo e($item->nama_kegiatan); ?></h5>
                    <p class="card-text">
                        <i class="fas fa-calendar-alt"></i> <?php echo e($item->tanggal_mulai->format('d M Y, H:i')); ?><br>
                        <i class="fas fa-map-marker-alt"></i> <?php echo e($item->lokasi); ?>

                    </p>
                    <p class="card-text"><?php echo e(Str::limit($item->deskripsi, 100)); ?></p>
                    <a href="<?php echo e(route('kegiatan.show', $item->id)); ?>" class="btn btn-primary">Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada kegiatan.</div>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?php echo e($kegiatan->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/kegiatan/index.blade.php ENDPATH**/ ?>