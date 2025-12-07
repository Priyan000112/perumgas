<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - RT/RW Management</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body style="font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #9CAF88 0%, #7A9B76 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px;">
    
    <div style="width: 100%; max-width: 480px;">
        <!-- Card -->
        <div style="background: white; border-radius: 24px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            
            <!-- Header -->
            <div style="text-align: center; margin-bottom: 32px;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #9CAF88 0%, #7A9B76 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                    <i class="fas fa-user-shield" style="color: white; font-size: 32px;"></i>
                </div>
                <h1 style="font-size: 32px; font-weight: 800; color: #1f2937; margin: 0 0 8px 0;">Admin Login</h1>
                <p style="color: #6b7280; font-size: 14px; margin: 0;">Masuk ke panel administrator</p>
            </div>

            <!-- Session Status -->
            <?php if(session('status')): ?>
                <div style="background: #d1fae5; border: 1px solid #6ee7b7; border-radius: 12px; padding: 12px; margin-bottom: 20px;">
                    <p style="color: #065f46; font-size: 14px; margin: 0;"><?php echo e(session('status')); ?></p>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div style="background: #fee2e2; border: 1px solid #fca5a5; border-radius: 12px; padding: 12px; margin-bottom: 20px;">
                    <p style="color: #991b1b; font-size: 14px; margin: 0;"><?php echo e(session('error')); ?></p>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" action="<?php echo e(route('admin.login.post')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px; font-size: 14px;">
                        <i class="fas fa-envelope" style="color: #9CAF88; margin-right: 8px;"></i>Email Admin
                    </label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="<?php echo e(old('email')); ?>"
                        required 
                        autofocus 
                        autocomplete="username"
                        placeholder="admin@email.com"
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s; box-sizing: border-box;"
                        onfocus="this.style.borderColor='#9CAF88'; this.style.boxShadow='0 0 0 3px rgba(156, 175, 136, 0.1)';"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none';"
                    >
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p style="color: #ef4444; font-size: 12px; margin-top: 4px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Password -->
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; font-weight: 600; color: #374151; margin-bottom: 8px; font-size: 14px;">
                        <i class="fas fa-lock" style="color: #9CAF88; margin-right: 8px;"></i>Password
                    </label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s; box-sizing: border-box;"
                        onfocus="this.style.borderColor='#9CAF88'; this.style.boxShadow='0 0 0 3px rgba(156, 175, 136, 0.1)';"
                        onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none';"
                    >
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p style="color: #ef4444; font-size: 12px; margin-top: 4px;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Remember -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            name="remember"
                            style="width: 16px; height: 16px; margin-right: 8px; cursor: pointer;"
                        >
                        <span style="color: #6b7280; font-size: 14px;">Ingat saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    style="width: 100%; padding: 14px; background: linear-gradient(135deg, #9CAF88 0%, #7A9B76 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s; box-sizing: border-box;"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 25px rgba(156, 175, 136, 0.4)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';"
                >
                    <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Login sebagai Admin
                </button>

                <!-- User Login Link -->
                <div style="text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <p style="color: #6b7280; font-size: 14px; margin: 0;">
                        Bukan admin? 
                        <a href="<?php echo e(route('login')); ?>" style="color: #9CAF88; font-weight: 700; text-decoration: none;">
                            Login sebagai User →
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <p style="text-align: center; color: white; margin-top: 24px; font-size: 13px;">
            © 2024 RT/RW Management System - Admin Panel
        </p>
    </div>

</body>
</html>
<?php /**PATH D:\Project\resources\views/auth/admin-login.blade.php ENDPATH**/ ?>