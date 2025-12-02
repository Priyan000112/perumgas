@echo off
echo ========================================
echo  Restart Laravel Server
echo ========================================
echo.

echo Clearing cache...
call php artisan route:clear
call php artisan config:clear
call php artisan cache:clear
call php artisan view:clear
echo.

echo Cache cleared!
echo.
echo Sekarang jalankan: php artisan serve
echo Atau tekan Ctrl+C di server yang running, lalu jalankan lagi
echo.
pause
