<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'RT/RW Management'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pistachio:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <style>
        body { 
            font-family: 'Pistachio', 'Inter', sans-serif; 
            background: #f8f9fa;
        }
        .navbar-dark { 
            background: linear-gradient(135deg, #00563B 0%, #003D2B 100%) !important; 
            box-shadow: 0 4px 20px rgba(0, 86, 59, 0.3);
            backdrop-filter: blur(10px);
        }
        .navbar-brand {
            color: #D4AF37 !important;
            font-weight: 800;
            font-size: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .nav-link {
            color: white !important;
            font-weight: 600;
            transition: all 0.3s;
        }
        .nav-link:hover {
            color: #D4AF37 !important;
            transform: translateY(-2px);
        }
        .card { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); 
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }
        .card:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15); 
        }
        .btn-primary { 
            background: linear-gradient(135deg, #00563B 0%, #003D2B 100%); 
            border: none; 
            box-shadow: 0 4px 15px rgba(0, 86, 59, 0.3);
            color: white;
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 50px;
        }
        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 6px 20px rgba(0, 86, 59, 0.4);
            background: linear-gradient(135deg, #003D2B 0%, #00563B 100%);
        }
        .btn-success { 
            background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%); 
            border: none;
            color: #1a1a1a;
            font-weight: 700;
        }
        .btn-warning { 
            background: linear-gradient(135deg, #FFD93D 0%, #F6D365 100%); 
            border: none; 
            color: #2D3436; 
        }
        .btn-danger { 
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); 
            border: none;
            color: white;
        }
        footer { 
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); 
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.2);
            color: white;
        }
        footer p {
            color: #D4AF37;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">RT/RW Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('berita.index')); ?>">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('laporan-keuangan.index')); ?>">Laporan Keuangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('kegiatan.index')); ?>">Kegiatan</a>
                    </li>
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('backend.dashboard')); ?>">Dashboard Admin</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('pengajuan-surat.create')); ?>">Ajukan Surat</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('pengajuan-surat.status')); ?>">Status Surat</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="nav-link btn btn-link">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <?php if(session('success')): ?>
            <div class="container">
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="container">
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; <?php echo e(date('Y')); ?> RT/RW Management. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\Project\resources\views/frontend/layouts/app.blade.php ENDPATH**/ ?>