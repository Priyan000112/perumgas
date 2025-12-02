

<?php $__env->startSection('title', 'Beranda - RT/RW Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="hero-section-bg" style="background-image: url('<?php echo e(asset('images/Jakarta.jpg')); ?>');">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center min-vh-60">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-content">
                    <h1 class="display-3 fw-bold mb-4 animate-fade-in">Selamat Datang di Website RT/RW</h1>
                    <p class="lead mb-4 animate-fade-in-delay fs-4">Sistem informasi dan administrasi untuk warga RT/RW</p>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('pengajuan-surat.create')); ?>" class="btn btn-hero btn-lg animate-fade-in-delay-2 me-3">
                            <i class="fas fa-paper-plane me-2"></i>Ajukan Surat
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-hero btn-lg animate-fade-in-delay-2 me-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-hero-outline btn-lg animate-fade-in-delay-2">
                            <i class="fas fa-user-plus me-2"></i>Daftar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="features-overlay"></div>
    <div class="container my-5 position-relative">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <div class="card-body text-center">
                        <i class="fas fa-newspaper display-4 text-primary"></i>
                        <h5 class="card-title mt-3">Berita & Pengumuman</h5>
                        <p class="card-text">Informasi terbaru seputar kegiatan RT/RW</p>
                        <a href="<?php echo e(route('berita.index')); ?>" class="btn btn-primary">Lihat Berita</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line display-4 text-success"></i>
                        <h5 class="card-title mt-3">Laporan Keuangan</h5>
                        <p class="card-text">Transparansi keuangan RT/RW</p>
                        <a href="<?php echo e(route('laporan-keuangan.index')); ?>" class="btn btn-success">Lihat Laporan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <div class="card-body text-center">
                        <i class="fas fa-file-signature display-4 text-warning"></i>
                        <h5 class="card-title mt-3">Pengajuan Surat</h5>
                        <p class="card-text">Ajukan surat domisili, pengantar, dll</p>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('pengajuan-surat.create')); ?>" class="btn btn-warning">Ajukan Surat</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-warning">Login Dulu</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-section">
    
    <?php if($beritaTerbaru->count() > 0): ?>
    <div class="container my-5 position-relative">
        <h2 class="mb-4 text-center">Berita Terbaru</h2>
        <div class="row">
            <?php $__currentLoopData = $beritaTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 feature-card">
                    <?php if($berita->gambar): ?>
                        <img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" class="card-img-top" alt="<?php echo e($berita->judul); ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <span class="badge bg-<?php echo e($berita->kategori == 'pengumuman' ? 'warning' : 'info'); ?>">
                            <?php echo e(ucfirst($berita->kategori)); ?>

                        </span>
                        <h5 class="card-title mt-2"><?php echo e($berita->judul); ?></h5>
                        <p class="card-text"><?php echo e(Str::limit(strip_tags($berita->konten), 100)); ?></p>
                        <a href="<?php echo e(route('berita.show', $berita->slug)); ?>" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if($kegiatanMendatang->count() > 0): ?>
    <div class="container my-5 position-relative">
    <h2 class="mb-4">Kegiatan Mendatang</h2>
    <div class="row">
        <?php $__currentLoopData = $kegiatanMendatang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kegiatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php if($kegiatan->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $kegiatan->gambar)); ?>" class="card-img-top" alt="<?php echo e($kegiatan->nama_kegiatan); ?>">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($kegiatan->nama_kegiatan); ?></h5>
                    <p class="card-text">
                        <i class="fas fa-calendar-alt"></i> <?php echo e($kegiatan->tanggal_mulai->format('d M Y, H:i')); ?><br>
                        <i class="fas fa-map-marker-alt"></i> <?php echo e($kegiatan->lokasi); ?>

                    </p>
                    <a href="<?php echo e(route('kegiatan.show', $kegiatan->id)); ?>" class="btn btn-sm btn-primary">Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Project\resources\views/frontend/home.blade.php ENDPATH**/ ?>