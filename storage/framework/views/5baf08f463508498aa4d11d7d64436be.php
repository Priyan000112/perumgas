

<?php $__env->startSection('title', 'Kelola Kegiatan'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kelola Kegiatan</h1>
    <a href="<?php echo e(route('backend.kegiatan.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Tambah Kegiatan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $kegiatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($item->nama_kegiatan); ?></td>
                        <td><?php echo e($item->tanggal_mulai->format('d M Y, H:i')); ?></td>
                        <td><?php echo e($item->lokasi); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($item->status == 'akan_datang' ? 'primary' : ($item->status == 'berlangsung' ? 'success' : 'secondary')); ?>">
                                <?php echo e(ucfirst(str_replace('_', ' ', $item->status))); ?>

                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('backend.kegiatan.edit', $item->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('backend.kegiatan.destroy', $item->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada kegiatan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($kegiatan->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/backend/kegiatan/index.blade.php ENDPATH**/ ?>