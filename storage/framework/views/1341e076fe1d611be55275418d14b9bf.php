

<?php $__env->startSection('title', 'Kelola Pengajuan Surat'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Kelola Pengajuan Surat</h1>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No. Surat</th>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pengajuan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($item->nomor_surat); ?></td>
                        <td><?php echo e($item->user->name); ?></td>
                        <td><?php echo e($item->getJenisSuratLabel()); ?></td>
                        <td><?php echo e($item->keperluan); ?></td>
                        <td>
                            <?php if($item->status == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php elseif($item->status == 'disetujui'): ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($item->created_at->format('d M Y')); ?></td>
                        <td>
                            <a href="<?php echo e(route('backend.pengajuan-surat.show', $item->id)); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center">Belum ada pengajuan surat.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($pengajuan->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/backend/pengajuan-surat/index.blade.php ENDPATH**/ ?>