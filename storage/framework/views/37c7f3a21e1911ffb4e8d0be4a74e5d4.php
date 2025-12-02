

<?php $__env->startSection('title', 'Laporan Keuangan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h1 class="mb-4">Laporan Keuangan RT/RW</h1>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $laporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <span class="badge bg-<?php echo e($item->periode == 'bulanan' ? 'primary' : 'success'); ?>">
                        <?php echo e(ucfirst($item->periode)); ?>

                    </span>
                    <h5 class="card-title mt-2"><?php echo e($item->judul); ?></h5>
                    <p class="text-muted">
                        <?php if($item->periode == 'bulanan'): ?>
                            <?php echo e($item->getNamaBulan()); ?> <?php echo e($item->tahun); ?>

                        <?php else: ?>
                            Tahun <?php echo e($item->tahun); ?>

                        <?php endif; ?>
                    </p>
                    <table class="table table-sm">
                        <tr>
                            <td>Saldo Awal</td>
                            <td class="text-end">Rp <?php echo e(number_format($item->saldo_awal, 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <td>Pemasukan</td>
                            <td class="text-end text-success">Rp <?php echo e(number_format($item->pemasukan, 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <td>Pengeluaran</td>
                            <td class="text-end text-danger">Rp <?php echo e(number_format($item->pengeluaran, 0, ',', '.')); ?></td>
                        </tr>
                        <tr class="fw-bold">
                            <td>Saldo Akhir</td>
                            <td class="text-end">Rp <?php echo e(number_format($item->saldo_akhir, 0, ',', '.')); ?></td>
                        </tr>
                    </table>
                    <a href="<?php echo e(route('laporan-keuangan.show', $item->id)); ?>" class="btn btn-primary btn-sm">Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada laporan keuangan.</div>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?php echo e($laporan->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/laporan-keuangan/index.blade.php ENDPATH**/ ?>