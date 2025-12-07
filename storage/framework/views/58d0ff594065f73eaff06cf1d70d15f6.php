

<?php $__env->startSection('title', 'Kelola Laporan Keuangan'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kelola Laporan Keuangan</h1>
    <a href="<?php echo e(route('backend.laporan-keuangan.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Tambah Laporan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Periode</th>
                        <th>Tahun</th>
                        <th>Saldo Akhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($item->judul); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($item->periode == 'bulanan' ? 'primary' : 'success'); ?>">
                                <?php echo e(ucfirst($item->periode)); ?>

                            </span>
                            <?php if($item->periode == 'bulanan'): ?>
                                - <?php echo e($item->getNamaBulan()); ?>

                            <?php endif; ?>
                        </td>
                        <td><?php echo e($item->tahun); ?></td>
                        <td>Rp <?php echo e(number_format($item->saldo_akhir, 0, ',', '.')); ?></td>
                        <td>
                            <a href="<?php echo e(route('backend.laporan-keuangan.edit', $item->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('backend.laporan-keuangan.destroy', $item->id)); ?>" method="POST" class="d-inline">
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
                        <td colspan="5" class="text-center">Belum ada laporan keuangan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($laporan->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/backend/laporan-keuangan/index.blade.php ENDPATH**/ ?>