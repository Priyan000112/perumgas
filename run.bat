@echo off
echo ========================================
echo  Jalankan Laravel RT/RW Management
echo ========================================
echo.

echo [1/4] Migrate Database...
call php artisan migrate
echo.

echo [2/4] Clear Config...
call php artisan config:clear
echo.

echo [3/4] Clear Cache...
call php artisan cache:clear
echo.

echo [4/4] Starting Server...
echo.
echo Server akan berjalan di: http://localhost:8000
echo Tekan Ctrl+C untuk stop server
echo.
echo Login Admin:
echo   Email: admin@rtrw.com
echo   Password: password
echo.
call php artisan serve
