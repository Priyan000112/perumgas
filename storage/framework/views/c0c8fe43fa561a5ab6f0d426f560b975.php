

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Dashboard Admin</h1>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Warga</h5>
                <h2><?php echo e($stats['total_warga']); ?></h2>
                <i class="fas fa-users display-4 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Surat Pending</h5>
                <h2><?php echo e($stats['surat_pending']); ?></h2>
                <i class="fas fa-clock display-4 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Surat Selesai</h5>
                <h2><?php echo e($stats['surat_selesai']); ?></h2>
                <i class="fas fa-check-circle display-4 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Kegiatan Aktif</h5>
                <h2><?php echo e($stats['kegiatan_aktif']); ?></h2>
                <i class="fas fa-calendar-check display-4 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Pengajuan Surat Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No. Surat</th>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $suratTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $surat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($surat->nomor_surat); ?></td>
                        <td><?php echo e($surat->user->name); ?></td>
                        <td><?php echo e($surat->getJenisSuratLabel()); ?></td>
                        <td>
                            <?php if($surat->status == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php elseif($surat->status == 'disetujui'): ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($surat->created_at->format('d M Y')); ?></td>
                        <td>
                            <a href="<?php echo e(route('backend.pengajuan-surat.show', $surat->id)); ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada pengajuan surat.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/backend/dashboard.blade.php ENDPATH**/ ?>