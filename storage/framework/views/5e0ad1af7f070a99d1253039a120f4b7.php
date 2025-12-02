

<?php $__env->startSection('title', 'Detail Pengajuan Surat'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Detail Pengajuan Surat</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Informasi Surat</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="200">Nomor Surat</td>
                        <td>: <strong><?php echo e($pengajuanSurat->nomor_surat); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Jenis Surat</td>
                        <td>: <?php echo e($pengajuanSurat->getJenisSuratLabel()); ?></td>
                    </tr>
                    <tr>
                        <td>Keperluan</td>
                        <td>: <?php echo e($pengajuanSurat->keperluan); ?></td>
                    </tr>
                    <tr>
                        <td>Keterangan</td>
                        <td>: <?php echo e($pengajuanSurat->keterangan ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>: 
                            <?php if($pengajuanSurat->status == 'pending'): ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php elseif($pengajuanSurat->status == 'disetujui'): ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Tanggal Pengajuan</td>
                        <td>: <?php echo e($pengajuanSurat->created_at->format('d M Y, H:i')); ?></td>
                    </tr>
                    <?php if($pengajuanSurat->tanggal_disetujui): ?>
                    <tr>
                        <td>Tanggal Diproses</td>
                        <td>: <?php echo e($pengajuanSurat->tanggal_disetujui->format('d M Y, H:i')); ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Data Pemohon</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="200">Nama</td>
                        <td>: <?php echo e($pengajuanSurat->user->name); ?></td>
                    </tr>
                    <tr>
                        <td>NIK</td>
                        <td>: <?php echo e($pengajuanSurat->user->nik ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>No. KK</td>
                        <td>: <?php echo e($pengajuanSurat->user->no_kk ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>: <?php echo e($pengajuanSurat->user->alamat ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>No. Telepon</td>
                        <td>: <?php echo e($pengajuanSurat->user->no_telepon ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <?php if($pengajuanSurat->status == 'pending'): ?>
        <div class="card mb-3">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Setujui Pengajuan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('backend.pengajuan-surat.approve', $pengajuanSurat->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan_admin" class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check-circle"></i> Setujui
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Tolak Pengajuan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('backend.pengajuan-surat.reject', $pengajuanSurat->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="catatan_admin" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-times-circle"></i> Tolak
                    </button>
                </form>
            </div>
        </div>
        <?php elseif($pengajuanSurat->status == 'disetujui'): ?>
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Cetak Surat</h5>
            </div>
            <div class="card-body">
                <p>Surat telah disetujui dan siap dicetak.</p>
                <a href="<?php echo e(route('backend.pengajuan-surat.print', $pengajuanSurat->id)); ?>" 
                   class="btn btn-primary w-100" target="_blank">
                    <i class="fas fa-print"></i> Cetak PDF
                </a>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Surat Ditolak</h5>
            </div>
            <div class="card-body">
                <p><strong>Alasan:</strong></p>
                <p><?php echo e($pengajuanSurat->catatan_admin); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if($pengajuanSurat->catatan_admin && $pengajuanSurat->status == 'disetujui'): ?>
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Catatan Admin</h5>
            </div>
            <div class="card-body">
                <?php echo e($pengajuanSurat->catatan_admin); ?>

            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="<?php echo e(route('backend.pengajuan-surat.index')); ?>" class="btn btn-secondary">Kembali</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/backend/pengajuan-surat/show.blade.php ENDPATH**/ ?>