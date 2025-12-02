@echo off
echo ========================================
echo  Applying GenZ Aesthetic Theme
echo ========================================
echo.

echo [1/2] Building Assets...
call npm run build
echo.

echo [2/2] Clearing Cache...
call php artisan view:clear
call php artisan cache:clear
echo.

echo ========================================
echo  Theme Applied Successfully!
echo ========================================
echo.
echo Refresh browser (Ctrl+F5) untuk lihat perubahan!
echo.
echo Warna baru:
echo - Purple Gradient untuk Primary
echo - Turquoise untuk Success
echo - Yellow untuk Warning
echo - Pink untuk Danger/Info
echo.
pause
