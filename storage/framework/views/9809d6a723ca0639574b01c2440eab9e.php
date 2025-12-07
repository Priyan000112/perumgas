

<?php $__env->startSection('title', 'Beranda - RT/RW Management'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section with 3D Elements -->
<div style="position: relative; background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); min-height: 80vh; display: flex; align-items: center; overflow: hidden;">
    <!-- 3D Floating Elements -->
    <div style="position: absolute; top: 10%; left: 5%; width: 100px; height: 100px; background: rgba(212, 175, 55, 0.2); border-radius: 50%; filter: blur(40px); animation: float 6s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: 20%; right: 10%; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; filter: blur(50px); animation: float 8s ease-in-out infinite reverse;"></div>
    <div style="position: absolute; top: 50%; right: 5%; width: 80px; height: 80px; background: rgba(26, 26, 26, 0.1); border-radius: 50%; filter: blur(30px); animation: float 7s ease-in-out infinite;"></div>
    
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div style="animation: fadeInLeft 1s ease-out;">
                    <div style="display: inline-block; background: rgba(212, 175, 55, 0.2); padding: 8px 20px; border-radius: 50px; margin-bottom: 20px;">
                        <span style="color: #D4AF37; font-weight: 700; font-size: 14px;">✨ SISTEM INFORMASI RT/RW</span>
                    </div>
                    <h1 style="font-size: 3.5rem; font-weight: 800; color: white; margin-bottom: 20px; text-shadow: 2px 2px 10px rgba(0,0,0,0.2); line-height: 1.2;">
                        Selamat Datang di<br>
                        <span style="color: #D4AF37;">Website RT/RW</span>
                    </h1>
                    <p style="font-size: 1.2rem; color: rgba(255,255,255,0.9); margin-bottom: 30px; line-height: 1.6;">
                        Platform digital modern untuk administrasi dan informasi warga RT/RW. Mudah, cepat, dan transparan.
                    </p>
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->isAdmin()): ?>
                                <a href="<?php echo e(route('backend.dashboard')); ?>" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); color: #1a1a1a; font-weight: 700; padding: 16px 40px; border-radius: 50px; text-decoration: none; box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3); transition: all 0.3s; display: inline-flex; align-items: center; gap: 10px;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(212, 175, 55, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(212, 175, 55, 0.3)';">
                                    <i class="fas fa-tachometer-alt"></i>Dashboard Admin
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('pengajuan-surat.create')); ?>" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); color: #1a1a1a; font-weight: 700; padding: 16px 40px; border-radius: 50px; text-decoration: none; box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3); transition: all 0.3s; display: inline-flex; align-items: center; gap: 10px;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(212, 175, 55, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(212, 175, 55, 0.3)';">
                                    <i class="fas fa-paper-plane"></i>Ajukan Surat
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); color: #1a1a1a; font-weight: 700; padding: 16px 40px; border-radius: 50px; text-decoration: none; box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3); transition: all 0.3s; display: inline-flex; align-items: center; gap: 10px;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(212, 175, 55, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(212, 175, 55, 0.3)';">
                                <i class="fas fa-sign-in-alt"></i>Mulai Sekarang
                            </a>
                            <a href="<?php echo e(route('register')); ?>" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); color: white; border: 2px solid rgba(255,255,255,0.3); font-weight: 700; padding: 16px 40px; border-radius: 50px; text-decoration: none; transition: all 0.3s; display: inline-flex; align-items: center; gap: 10px;" onmouseover="this.style.background='white'; this.style.color='#00563B';" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.color='white';">
                                <i class="fas fa-user-plus"></i>Daftar Gratis
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div style="animation: fadeInRight 1s ease-out; text-align: center;">
                    <!-- Modern 3D Illustration -->
                    <div style="position: relative; width: 100%; max-width: 500px; margin: 0 auto;">
                        <!-- Main Card -->
                        <div style="background: rgba(255,255,255,0.15); backdrop-filter: blur(30px); border-radius: 40px; padding: 50px; border: 3px solid rgba(212, 175, 55, 0.3); box-shadow: 0 30px 80px rgba(0,0,0,0.3); position: relative;">
                            <!-- 3D Layered Houses -->
                            <div style="position: relative; display: flex; justify-content: center; align-items: flex-end; gap: 15px; margin-bottom: 30px;">
                                <!-- House 1 -->
                                <div style="position: relative; animation: float 3s ease-in-out infinite;">
                                    <div style="width: 80px; height: 90px; background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); border-radius: 15px 15px 5px 5px; box-shadow: 0 15px 40px rgba(212, 175, 55, 0.4); position: relative;">
                                        <div style="position: absolute; top: -25px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 50px solid transparent; border-right: 50px solid transparent; border-bottom: 35px solid #D4AF37; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.2));"></div>
                                        <div style="position: absolute; bottom: 15px; left: 50%; transform: translateX(-50%); width: 25px; height: 35px; background: rgba(0,0,0,0.3); border-radius: 3px;"></div>
                                        <div style="position: absolute; top: 20px; left: 10px; width: 15px; height: 15px; background: rgba(255,255,255,0.3); border-radius: 2px;"></div>
                                        <div style="position: absolute; top: 20px; right: 10px; width: 15px; height: 15px; background: rgba(255,255,255,0.3); border-radius: 2px;"></div>
                                    </div>
                                </div>
                                <!-- House 2 (Center - Larger) -->
                                <div style="position: relative; animation: float 3s ease-in-out infinite 0.5s;">
                                    <div style="width: 100px; height: 110px; background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.7) 100%); border-radius: 20px 20px 8px 8px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); position: relative; border: 3px solid rgba(212, 175, 55, 0.5);">
                                        <div style="position: absolute; top: -30px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 60px solid transparent; border-right: 60px solid transparent; border-bottom: 40px solid rgba(255,255,255,0.9); filter: drop-shadow(0 5px 15px rgba(0,0,0,0.2));"></div>
                                        <div style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); width: 30px; height: 40px; background: #00563B; border-radius: 5px;"></div>
                                        <div style="position: absolute; top: 25px; left: 12px; width: 18px; height: 18px; background: rgba(0, 86, 59, 0.2); border-radius: 3px;"></div>
                                        <div style="position: absolute; top: 25px; right: 12px; width: 18px; height: 18px; background: rgba(0, 86, 59, 0.2); border-radius: 3px;"></div>
                                        <div style="position: absolute; top: 50px; left: 12px; width: 18px; height: 18px; background: rgba(0, 86, 59, 0.2); border-radius: 3px;"></div>
                                        <div style="position: absolute; top: 50px; right: 12px; width: 18px; height: 18px; background: rgba(0, 86, 59, 0.2); border-radius: 3px;"></div>
                                    </div>
                                </div>
                                <!-- House 3 -->
                                <div style="position: relative; animation: float 3s ease-in-out infinite 1s;">
                                    <div style="width: 75px; height: 85px; background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); border-radius: 12px 12px 5px 5px; box-shadow: 0 15px 40px rgba(0, 86, 59, 0.4); position: relative;">
                                        <div style="position: absolute; top: -22px; left: 50%; transform: translateX(-50%); width: 0; height: 0; border-left: 45px solid transparent; border-right: 45px solid transparent; border-bottom: 30px solid #00563B; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.2));"></div>
                                        <div style="position: absolute; bottom: 12px; left: 50%; transform: translateX(-50%); width: 22px; height: 32px; background: rgba(212, 175, 55, 0.8); border-radius: 3px;"></div>
                                        <div style="position: absolute; top: 18px; left: 8px; width: 14px; height: 14px; background: rgba(212, 175, 55, 0.3); border-radius: 2px;"></div>
                                        <div style="position: absolute; top: 18px; right: 8px; width: 14px; height: 14px; background: rgba(212, 175, 55, 0.3); border-radius: 2px;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Decorative Elements -->
                            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 20px;">
                                <div style="width: 12px; height: 12px; background: #D4AF37; border-radius: 50%; box-shadow: 0 0 20px rgba(212, 175, 55, 0.6);"></div>
                                <div style="width: 12px; height: 12px; background: white; border-radius: 50%; box-shadow: 0 0 20px rgba(255, 255, 255, 0.6);"></div>
                                <div style="width: 12px; height: 12px; background: #00563B; border-radius: 50%; box-shadow: 0 0 20px rgba(0, 86, 59, 0.6);"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}
@keyframes fadeInLeft {
    from { opacity: 0; transform: translateX(-50px); }
    to { opacity: 1; transform: translateX(0); }
}
@keyframes fadeInRight {
    from { opacity: 0; transform: translateX(50px); }
    to { opacity: 1; transform: translateX(0); }
}
</style>

<!-- Features Section with Modern 3D Cards -->
<div style="background: #f8f9fa; padding: 100px 0; position: relative;">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5">
            <h2 style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin-bottom: 15px;">
                Layanan <span style="color: #00563B;">Kami</span>
            </h2>
            <p style="font-size: 1.1rem; color: #666; max-width: 600px; margin: 0 auto;">
                Akses mudah ke semua layanan administrasi RT/RW dalam satu platform
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: 3px solid #00563B; border-radius: 25px; box-shadow: 0 15px 50px rgba(0, 86, 59, 0.2); transition: all 0.4s; background: white; position: relative; overflow: visible;" onmouseover="this.style.transform='translateY(-15px) scale(1.02)'; this.style.boxShadow='0 25px 70px rgba(0, 86, 59, 0.3)'; this.style.borderColor='#D4AF37';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 50px rgba(0, 86, 59, 0.2)'; this.style.borderColor='#00563B';">
                    <div style="position: absolute; top: -30px; left: 50%; transform: translateX(-50%); width: 90px; height: 90px; background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); border-radius: 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0, 86, 59, 0.4); border: 5px solid white;">
                        <i class="fas fa-newspaper" style="font-size: 40px; color: white;"></i>
                    </div>
                    <div class="card-body text-center" style="padding: 60px 30px 30px;">
                        <h5 style="font-size: 1.4rem; font-weight: 800; color: #1a1a1a; margin-bottom: 15px;">Berita & Pengumuman</h5>
                        <p style="color: #666; margin-bottom: 25px; line-height: 1.6;">Informasi terbaru seputar kegiatan dan pengumuman penting RT/RW</p>
                        <a href="<?php echo e(route('berita.index')); ?>" style="background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); color: white; border: none; border-radius: 50px; padding: 12px 35px; font-weight: 700; text-decoration: none; display: inline-block; transition: all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #D4AF37 0%, #B8941F 100%)'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='linear-gradient(135deg, #00563B 0%, #003D2B 100%)'; this.style.transform='scale(1)';">
                            Lihat Berita <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: 3px solid #D4AF37; border-radius: 25px; box-shadow: 0 15px 50px rgba(212, 175, 55, 0.2); transition: all 0.4s; background: white; position: relative; overflow: visible;" onmouseover="this.style.transform='translateY(-15px) scale(1.02)'; this.style.boxShadow='0 25px 70px rgba(212, 175, 55, 0.3)'; this.style.borderColor='#00563B';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 50px rgba(212, 175, 55, 0.2)'; this.style.borderColor='#D4AF37';">
                    <div style="position: absolute; top: -30px; left: 50%; transform: translateX(-50%); width: 90px; height: 90px; background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); border-radius: 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4); border: 5px solid white;">
                        <i class="fas fa-chart-line" style="font-size: 40px; color: #1a1a1a;"></i>
                    </div>
                    <div class="card-body text-center" style="padding: 60px 30px 30px;">
                        <h5 style="font-size: 1.4rem; font-weight: 800; color: #1a1a1a; margin-bottom: 15px;">Laporan Keuangan</h5>
                        <p style="color: #666; margin-bottom: 25px; line-height: 1.6;">Transparansi pengelolaan keuangan RT/RW yang dapat diakses kapan saja</p>
                        <a href="<?php echo e(route('laporan-keuangan.index')); ?>" style="background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); color: #1a1a1a; border: none; border-radius: 50px; padding: 12px 35px; font-weight: 700; text-decoration: none; display: inline-block; transition: all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #00563B 0%, #003D2B 100%)'; this.style.color='white'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='linear-gradient(135deg, #D4AF37 0%, #B8941F 100%)'; this.style.color='#1a1a1a'; this.style.transform='scale(1)';">
                            Lihat Laporan <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php if(!auth()->check() || !auth()->user()->isAdmin()): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border: 3px solid #1a1a1a; border-radius: 25px; box-shadow: 0 15px 50px rgba(26, 26, 26, 0.2); transition: all 0.4s; background: white; position: relative; overflow: visible;" onmouseover="this.style.transform='translateY(-15px) scale(1.02)'; this.style.boxShadow='0 25px 70px rgba(26, 26, 26, 0.3)'; this.style.borderColor='#D4AF37';" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 15px 50px rgba(26, 26, 26, 0.2)'; this.style.borderColor='#1a1a1a';">
                    <div style="position: absolute; top: -30px; left: 50%; transform: translateX(-50%); width: 90px; height: 90px; background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); border-radius: 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(26, 26, 26, 0.4); border: 5px solid white;">
                        <i class="fas fa-file-signature" style="font-size: 40px; color: #D4AF37;"></i>
                    </div>
                    <div class="card-body text-center" style="padding: 60px 30px 30px;">
                        <h5 style="font-size: 1.4rem; font-weight: 800; color: #1a1a1a; margin-bottom: 15px;">Pengajuan Surat</h5>
                        <p style="color: #666; margin-bottom: 25px; line-height: 1.6;">Ajukan surat domisili, pengantar, dan surat lainnya secara online</p>
                        <?php if(auth()->guard()->check()): ?>
                            <a href="<?php echo e(route('pengajuan-surat.create')); ?>" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); color: #D4AF37; border: none; border-radius: 50px; padding: 12px 35px; font-weight: 700; text-decoration: none; display: inline-block; transition: all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #D4AF37 0%, #B8941F 100%)'; this.style.color='#1a1a1a'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)'; this.style.color='#D4AF37'; this.style.transform='scale(1)';">
                                Ajukan Surat <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); color: #D4AF37; border: none; border-radius: 50px; padding: 12px 35px; font-weight: 700; text-decoration: none; display: inline-block; transition: all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #D4AF37 0%, #B8941F 100%)'; this.style.color='#1a1a1a'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)'; this.style.color='#D4AF37'; this.style.transform='scale(1)';">
                                Login Dulu <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>



<!-- Info Section -->
<div style="background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); padding: 80px 0; position: relative; overflow: hidden;">
    <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: rgba(212, 175, 55, 0.1); border-radius: 50%; filter: blur(80px);"></div>
    <div style="position: absolute; bottom: -150px; left: -150px; width: 400px; height: 400px; background: rgba(255, 255, 255, 0.05); border-radius: 50%; filter: blur(100px);"></div>
    
    <div class="container position-relative" style="z-index: 2;">
        <div class="row">
            <!-- Kantor Info -->
            <div class="col-lg-4 mb-4">
                <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; border: 2px solid rgba(212, 175, 55, 0.2); height: 100%;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                        <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-building" style="font-size: 28px; color: #1a1a1a;"></i>
                        </div>
                        <div>
                            <h4 style="color: #D4AF37; font-weight: 800; margin: 0; font-size: 1.3rem;">KANTOR RT/RW</h4>
                            <p style="color: rgba(255,255,255,0.7); margin: 0; font-size: 0.9rem;">Informasi Kontak</p>
                        </div>
                    </div>
                    <div style="border-top: 2px solid rgba(212, 175, 55, 0.2); padding-top: 20px;">
                        <p style="color: white; margin-bottom: 15px; line-height: 1.6;">
                            <i class="fas fa-map-marker-alt" style="color: #D4AF37; margin-right: 10px; width: 20px;"></i>
                            Jl. Contoh No. 123, RT 001/RW 002<br>
                            <span style="margin-left: 30px;">Jakarta Selatan, DKI Jakarta</span>
                        </p>
                        <p style="color: white; margin-bottom: 15px;">
                            <i class="fas fa-phone" style="color: #D4AF37; margin-right: 10px; width: 20px;"></i>
                            (021) 1234-5678
                        </p>
                        <p style="color: white; margin: 0;">
                            <i class="fas fa-envelope" style="color: #D4AF37; margin-right: 10px; width: 20px;"></i>
                            info@rtrw.com
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Media Sosial -->
            <div class="col-lg-4 mb-4">
                <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; border: 2px solid rgba(212, 175, 55, 0.2); height: 100%;">
                    <h4 style="color: #D4AF37; font-weight: 800; margin-bottom: 20px; font-size: 1.3rem;">
                        <i class="fas fa-share-alt" style="margin-right: 10px;"></i>Media Sosial
                    </h4>
                    <div style="border-top: 2px solid rgba(212, 175, 55, 0.2); padding-top: 20px;">
                        <p style="color: rgba(255,255,255,0.8); margin-bottom: 25px;">Ikuti kami untuk update terbaru</p>
                        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                            <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; border: 2px solid rgba(212, 175, 55, 0.2);" onmouseover="this.style.background='#D4AF37'; this.style.transform='translateY(-5px)';" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(0)';">
                                <i class="fab fa-facebook-f" style="color: white; font-size: 20px;"></i>
                            </a>
                            <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; border: 2px solid rgba(212, 175, 55, 0.2);" onmouseover="this.style.background='#D4AF37'; this.style.transform='translateY(-5px)';" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(0)';">
                                <i class="fab fa-instagram" style="color: white; font-size: 20px;"></i>
                            </a>
                            <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; border: 2px solid rgba(212, 175, 55, 0.2);" onmouseover="this.style.background='#D4AF37'; this.style.transform='translateY(-5px)';" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(0)';">
                                <i class="fab fa-youtube" style="color: white; font-size: 20px;"></i>
                            </a>
                            <a href="#" style="width: 50px; height: 50px; background: rgba(255,255,255,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; border: 2px solid rgba(212, 175, 55, 0.2);" onmouseover="this.style.background='#D4AF37'; this.style.transform='translateY(-5px)';" onmouseout="this.style.background='rgba(255,255,255,0.1)'; this.style.transform='translateY(0)';">
                                <i class="fab fa-whatsapp" style="color: white; font-size: 20px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Peta Wilayah -->
            <div class="col-lg-4 mb-4">
                <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; border: 2px solid rgba(212, 175, 55, 0.2); height: 100%;">
                    <h4 style="color: #D4AF37; font-weight: 800; margin-bottom: 20px; font-size: 1.3rem;">
                        <i class="fas fa-map" style="margin-right: 10px;"></i>Peta Wilayah
                    </h4>
                    <div style="border-top: 2px solid rgba(212, 175, 55, 0.2); padding-top: 20px;">
                        <div style="background: rgba(255,255,255,0.9); border-radius: 15px; overflow: hidden; height: 200px; display: flex; align-items: center; justify-content: center;">
                            <div style="text-align: center; padding: 20px;">
                                <i class="fas fa-map-marked-alt" style="font-size: 60px; color: #00563B; margin-bottom: 15px;"></i>
                                <p style="color: #666; margin: 0; font-weight: 600;">Lihat Peta Lokasi</p>
                                <a href="https://maps.google.com" target="_blank" style="display: inline-block; margin-top: 10px; padding: 8px 20px; background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); color: white; border-radius: 50px; text-decoration: none; font-size: 0.9rem; font-weight: 600;">
                                    Buka Maps <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Section -->
<div style="background: #f8f9fa; padding: 60px 0;">
    
    <?php if($beritaTerbaru->count() > 0): ?>
    <div class="container my-5 position-relative">
        <h2 style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin-bottom: 40px; text-align: center;">
            Berita <span style="color: #00563B;">Terbaru</span>
        </h2>
        <div class="row">
            <?php $__currentLoopData = $beritaTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div style="background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(0,0,0,0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)';">
                    <?php if($berita->gambar): ?>
                        <div style="height: 200px; overflow: hidden; position: relative;">
                            <img src="<?php echo e(asset('storage/' . $berita->gambar)); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="<?php echo e($berita->judul); ?>">
                            <div style="position: absolute; top: 15px; left: 15px;">
                                <span style="background: <?php echo e($berita->kategori == 'pengumuman' ? '#D4AF37' : 'rgba(0,0,0,0.7)'); ?>; color: white; padding: 6px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; backdrop-filter: blur(10px);">
                                    <?php echo e(ucfirst($berita->kategori)); ?>

                                </span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="height: 200px; background: linear-gradient(135deg, rgba(0, 86, 59, 0.3) 0%, rgba(0, 61, 43, 0.3) 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-newspaper" style="font-size: 60px; color: rgba(212, 175, 55, 0.5);"></i>
                        </div>
                    <?php endif; ?>
                    <div style="padding: 25px;">
                        <h5 style="font-size: 1.3rem; font-weight: 800; color: white; margin-bottom: 15px; line-height: 1.4;">
                            <?php echo e($berita->judul); ?>

                        </h5>
                        <p style="color: rgba(255,255,255,0.8); font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px; text-align: justify;">
                            <?php echo e(Str::limit(strip_tags($berita->konten), 120)); ?>

                        </p>
                        <a href="<?php echo e(route('berita.show', $berita->slug)); ?>" style="display: inline-block; background: #DC3545; color: white; padding: 10px 25px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 0.9rem; transition: all 0.3s;" onmouseover="this.style.background='#C82333'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='#DC3545'; this.style.transform='scale(1)';">
                            Read more
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if($kegiatanMendatang->count() > 0): ?>
    <div class="container my-5 position-relative">
        <h2 style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin-bottom: 40px; text-align: center;">
            Kegiatan <span style="color: #00563B;">Mendatang</span>
        </h2>
        <div class="row">
            <?php $__currentLoopData = $kegiatanMendatang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kegiatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div style="background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.3s; height: 100%;" onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 40px rgba(0,0,0,0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.1)';">
                    <?php if($kegiatan->gambar): ?>
                        <div style="height: 200px; overflow: hidden; position: relative;">
                            <img src="<?php echo e(asset('storage/' . $kegiatan->gambar)); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="<?php echo e($kegiatan->nama_kegiatan); ?>">
                            <div style="position: absolute; top: 15px; right: 15px;">
                                <span style="background: #D4AF37; color: #1a1a1a; padding: 6px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: 700;">
                                    <i class="fas fa-calendar-check"></i> Upcoming
                                </span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div style="height: 200px; background: linear-gradient(135deg, rgba(0, 86, 59, 0.3) 0%, rgba(0, 61, 43, 0.3) 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar-alt" style="font-size: 60px; color: rgba(212, 175, 55, 0.5);"></i>
                        </div>
                    <?php endif; ?>
                    <div style="padding: 25px;">
                        <h5 style="font-size: 1.3rem; font-weight: 800; color: white; margin-bottom: 15px; line-height: 1.4;">
                            <?php echo e($kegiatan->nama_kegiatan); ?>

                        </h5>
                        <div style="margin-bottom: 20px;">
                            <p style="color: rgba(255,255,255,0.8); font-size: 0.95rem; margin-bottom: 10px;">
                                <i class="fas fa-calendar-alt" style="color: #D4AF37; margin-right: 8px; width: 20px;"></i>
                                <?php echo e($kegiatan->tanggal_mulai->format('d M Y, H:i')); ?>

                            </p>
                            <p style="color: rgba(255,255,255,0.8); font-size: 0.95rem; margin: 0;">
                                <i class="fas fa-map-marker-alt" style="color: #D4AF37; margin-right: 8px; width: 20px;"></i>
                                <?php echo e($kegiatan->lokasi); ?>

                            </p>
                        </div>
                        <a href="<?php echo e(route('kegiatan.show', $kegiatan->id)); ?>" style="display: inline-block; background: #D4AF37; color: #1a1a1a; padding: 10px 25px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 0.9rem; transition: all 0.3s;" onmouseover="this.style.background='#B8941F'; this.style.transform='scale(1.05)';" onmouseout="this.style.background='#D4AF37'; this.style.transform='scale(1)';">
                            Detail
                        </a>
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