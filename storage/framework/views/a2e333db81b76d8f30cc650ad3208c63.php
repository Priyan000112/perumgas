

<?php $__env->startSection('title', $kegiatan->nama_kegiatan); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('kegiatan.index')); ?>">Kegiatan</a></li>
                    <li class="breadcrumb-item active"><?php echo e($kegiatan->nama_kegiatan); ?></li>
                </ol>
            </nav>

            <span class="badge bg-<?php echo e($kegiatan->status == 'akan_datang' ? 'primary' : ($kegiatan->status == 'berlangsung' ? 'success' : 'secondary')); ?>">
                <?php echo e(ucfirst(str_replace('_', ' ', $kegiatan->status))); ?>

            </span>
            <h1 class="mt-2"><?php echo e($kegiatan->nama_kegiatan); ?></h1>

            <?php if($kegiatan->gambar): ?>
                <img src="<?php echo e(asset('storage/' . $kegiatan->gambar)); ?>" class="img-fluid rounded mb-4" alt="<?php echo e($kegiatan->nama_kegiatan); ?>">
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Informasi Kegiatan</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><i class="fas fa-calendar-alt"></i> Tanggal Mulai</td>
                            <td>: <?php echo e($kegiatan->tanggal_mulai->format('d M Y, H:i')); ?></td>
                        </tr>
                        <?php if($kegiatan->tanggal_selesai): ?>
                        <tr>
                            <td><i class="fas fa-calendar-check"></i> Tanggal Selesai</td>
                            <td>: <?php echo e($kegiatan->tanggal_selesai->format('d M Y, H:i')); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td><i class="fas fa-map-marker-alt"></i> Lokasi</td>
                            <td>: <?php echo e($kegiatan->lokasi); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="content">
                <h5>Deskripsi</h5>
                <?php echo nl2br(e($kegiatan->deskripsi)); ?>

            </div>

            <div class="mt-4">
                <a href="<?php echo e(route('kegiatan.index')); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/kegiatan/show.blade.php ENDPATH**/ ?>