@echo off
echo ========================================
echo  Instalasi Laravel RT/RW Management
echo ========================================
echo.

echo [0/11] Membuat folder yang diperlukan...
if not exist "bootstrap\cache" mkdir "bootstrap\cache"
if not exist "storage\app" mkdir "storage\app"
if not exist "storage\app\public" mkdir "storage\app\public"
if not exist "storage\framework" mkdir "storage\framework"
if not exist "storage\framework\cache" mkdir "storage\framework\cache"
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\testing" mkdir "storage\framework\testing"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\logs" mkdir "storage\logs"
echo Folder berhasil dibuat!
echo.

echo [1/11] Install Composer Dependencies...
call composer install --no-interaction
if %errorlevel% neq 0 (
    echo Error: Composer install gagal!
    pause
    exit /b 1
)
echo.

echo [2/11] Copy Environment File...
if not exist .env (
    copy .env.example .env
    echo File .env berhasil dibuat
) else (
    echo File .env sudah ada
)
echo.

echo [3/11] Generate Application Key...
call php artisan key:generate
echo.

echo [4/11] Install Laravel Breeze...
call composer require laravel/breeze --dev --no-interaction
echo.

echo [5/11] Install Breeze Blade...
call php artisan breeze:install blade --no-interaction
echo.

echo [6/11] Install DomPDF...
call composer require barryvdh/laravel-dompdf --no-interaction
echo.

echo [7/11] Install NPM Dependencies...
call npm install
echo.

echo [8/11] Build Assets...
call npm run build
echo.

echo [9/11] Create Storage Link...
call php artisan storage:link
echo.

echo [10/11] Setup Database...
echo PERHATIAN: Pastikan MySQL sudah running di Laragon!
echo Database akan dibuat dengan nama: rt_rw_management
echo.
set /p continue="Lanjutkan? (Y/N): "
if /i "%continue%"=="Y" (
    call php artisan migrate --seed
    echo.
) else (
    echo.
    echo Lewati migration. Jalankan manual: php artisan migrate --seed
    echo.
)

echo [11/11] Clear Cache...
call php artisan config:clear
call php artisan cache:clear
call php artisan view:clear
echo.

echo ========================================
echo  Instalasi Selesai!
echo ========================================
echo.
echo Login Admin:
echo   Email: admin@rtrw.com
echo   Password: password
echo.
echo Login Warga:
echo   Email: warga@test.com
echo   Password: password
echo.
echo Jalankan server dengan: php artisan serve
echo Atau buka: http://localhost (jika pakai Laragon)
echo.
pause
