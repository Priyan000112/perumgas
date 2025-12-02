

<?php $__env->startSection('title', 'Status Pengajuan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h1 class="mb-4">Status Pengajuan Surat</h1>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Jenis Surat</th>
                            <th>Keperluan</th>
                            <th>Tanggal Ajukan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $pengajuan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($item->nomor_surat); ?></td>
                            <td><?php echo e($item->getJenisSuratLabel()); ?></td>
                            <td><?php echo e($item->keperluan); ?></td>
                            <td><?php echo e($item->created_at->format('d M Y')); ?></td>
                            <td>
                                <?php if($item->status == 'pending'): ?>
                                    <span class="badge bg-warning">Menunggu</span>
                                <?php elseif($item->status == 'disetujui'): ?>
                                    <span class="badge bg-success">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info" 
                                        data-bs-toggle="modal" data-bs-target="#detailModal<?php echo e($item->id); ?>">
                                    <i class="fas fa-eye"></i> Detail
                                </button>
                                
                                <?php if($item->status == 'disetujui'): ?>
                                    <a href="<?php echo e(route('backend.pengajuan-surat.print', $item->id)); ?>" 
                                       class="btn btn-sm btn-success" target="_blank">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($item->status == 'pending'): ?>
                                    <form action="<?php echo e(route('pengajuan-surat.cancel', $item->id)); ?>" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-times"></i> Batalkan
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal<?php echo e($item->id); ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Pengajuan Surat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="40%">No. Surat</th>
                                                <td><?php echo e($item->nomor_surat); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Jenis Surat</th>
                                                <td><?php echo e($item->getJenisSuratLabel()); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Keperluan</th>
                                                <td><?php echo e($item->keperluan); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Keterangan</th>
                                                <td><?php echo e($item->keterangan ?? '-'); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal Ajukan</th>
                                                <td><?php echo e($item->created_at->format('d M Y H:i')); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td>
                                                    <?php if($item->status == 'pending'): ?>
                                                        <span class="badge bg-warning">Menunggu</span>
                                                    <?php elseif($item->status == 'disetujui'): ?>
                                                        <span class="badge bg-success">Disetujui</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Ditolak</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php if($item->catatan_admin): ?>
                                            <tr>
                                                <th>Catatan Admin</th>
                                                <td><?php echo e($item->catatan_admin); ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <?php if($item->tanggal_diproses): ?>
                                            <tr>
                                                <th>Tanggal Diproses</th>
                                                <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_diproses)->format('d M Y H:i')); ?></td>
                                            </tr>
                                            <?php endif; ?>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pengajuan surat.</td>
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
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/pengajuan-surat/status.blade.php ENDPATH**/ ?>