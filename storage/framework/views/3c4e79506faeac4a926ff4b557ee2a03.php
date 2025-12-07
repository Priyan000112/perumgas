

<?php $__env->startSection('title', 'Ajukan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h1 class="mb-4"><i class="fas fa-file-alt"></i> Form Pengajuan Surat</h1>

            <div class="card shadow">
                <div class="card-body p-4">
                    <form method="POST" action="<?php echo e(route('pengajuan-surat.store')); ?>">
                        <?php echo csrf_field(); ?>

                        <!-- Data Pemohon (Read-only) -->
                        <h5 class="mb-3 text-primary"><i class="fas fa-user"></i> Data Pemohon</h5>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Data di bawah ini diambil dari profil Anda. Jika ada yang perlu diubah, silakan hubungi admin RT/RW.
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?php echo e(auth()->user()->name); ?>" disabled style="background-color: #f8f9fa; cursor: not-allowed;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">NIK</label>
                                <input type="text" class="form-control" value="<?php echo e(auth()->user()->nik ?? 'Belum diisi'); ?>" disabled style="background-color: #f8f9fa; cursor: not-allowed;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">No. KK</label>
                                <input type="text" class="form-control" value="<?php echo e(auth()->user()->no_kk ?? 'Belum diisi'); ?>" disabled style="background-color: #f8f9fa; cursor: not-allowed;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">No. Telepon</label>
                                <input type="text" class="form-control" value="<?php echo e(auth()->user()->no_telepon ?? 'Belum diisi'); ?>" disabled style="background-color: #f8f9fa; cursor: not-allowed;">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Alamat</label>
                                <textarea class="form-control" rows="2" disabled style="background-color: #f8f9fa; cursor: not-allowed;"><?php echo e(auth()->user()->alamat ?? 'Belum diisi'); ?></textarea>
                            </div>
                        </div>

                        <hr class="my-4">


                        <!-- Detail Pengajuan Surat -->
                        <h5 class="mb-3 text-primary"><i class="fas fa-file-signature"></i> Detail Pengajuan Surat</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Surat <span class="text-danger">*</span></label>
                            <select name="jenis_surat" class="form-select <?php $__errorArgs = ['jenis_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Pilih Jenis Surat</option>
                                <option value="domisili" <?php echo e(old('jenis_surat') == 'domisili' ? 'selected' : ''); ?>>Surat Keterangan Domisili</option>
                                <option value="pengantar" <?php echo e(old('jenis_surat') == 'pengantar' ? 'selected' : ''); ?>>Surat Pengantar RT/RW</option>
                                <option value="keterangan_lainnya" <?php echo e(old('jenis_surat') == 'keterangan_lainnya' ? 'selected' : ''); ?>>Surat Keterangan Lainnya</option>
                            </select>
                            <?php $__errorArgs = ['jenis_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Keperluan <span class="text-danger">*</span></label>
                            <input type="text" name="keperluan" class="form-control <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   value="<?php echo e(old('keperluan')); ?>" placeholder="Contoh: Melamar pekerjaan, Pendaftaran sekolah, dll" required>
                            <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Jelaskan untuk keperluan apa surat ini dibutuhkan</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Keterangan Tambahan</label>
                            <textarea name="keterangan" class="form-control <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      rows="4" placeholder="Informasi tambahan yang perlu diketahui admin (opsional)"><?php echo e(old('keterangan')); ?></textarea>
                            <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Contoh: Waktu pengambilan surat, catatan khusus, dll</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Informasi:</strong> Pengajuan akan diproses oleh admin RT/RW. Anda dapat melihat status pengajuan di menu <strong>"Status Surat"</strong>. Proses persetujuan biasanya memakan waktu 1-3 hari kerja.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                            </button>
                            <a href="<?php echo e(route('home')); ?>" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="card mt-4 border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-question-circle"></i> Informasi Penting</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Pastikan data diri Anda sudah lengkap dan benar</li>
                        <li>Surat yang sudah disetujui dapat diunduh dalam format PDF</li>
                        <li>Jika ada perubahan data, hubungi admin RT/RW</li>
                        <li>Pengajuan yang ditolak akan disertai dengan catatan dari admin</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/pengajuan-surat/create.blade.php ENDPATH**/ ?>