@echo off
echo ========================================
echo  Fix Errors Laravel
echo ========================================
echo.

echo [1/5] Dump Autoload...
call composer dump-autoload
echo.

echo [2/5] Clear Config...
call php artisan config:clear
echo.

echo [3/5] Clear Cache...
call php artisan cache:clear
echo.

echo [4/5] Clear View...
call php artisan view:clear
echo.

echo [5/5] Run Migration...
call php artisan migrate --seed
echo.

echo ========================================
echo  Fix Selesai!
echo ========================================
echo.
echo Sekarang jalankan: php artisan serve
echo.
pause
