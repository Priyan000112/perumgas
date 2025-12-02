# Panduan Instalasi Sistem RT/RW Management

## Persyaratan Sistem
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM (untuk compile assets)

## Langkah-Langkah Instalasi

### 1. Persiapan Database
Buat database baru di MySQL:
```sql
CREATE DATABASE rt_rw_management;
```

### 2. Install Dependencies PHP
```bash
composer install
```

### 3. Konfigurasi Environment
```bash
copy .env.example .env
```

Edit file `.env`:
```
APP_NAME="RT/RW Management"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rt_rw_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Key
```bash
php artisan key:generate
```

### 5. Install Laravel Breeze (Autentikasi)
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

### 6. Install DomPDF
```bash
composer require barryvdh/laravel-dompdf
```

### 7. Compile Assets
```bash
npm install
npm run build
```

### 8. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
```

### 9. Buat Storage Link
```bash
php artisan storage:link
```

### 10. Set Permission (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

### 11. Jalankan Server
```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

## Login Akun Default

### Admin
- Email: `admin@rtrw.com`
- Password: `password`

### Warga
- Email: `warga@test.com`
- Password: `password`

## Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Storage link
```bash
php artisan storage:link
```

### Error: Permission denied
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Migration
```bash
php artisan migrate:fresh --seed
```

## Deployment ke Production

1. Set environment production di `.env`:
```
APP_ENV=production
APP_DEBUG=false
```

2. Optimize aplikasi:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Set permission yang tepat untuk folder storage dan bootstrap/cache

4. Gunakan web server seperti Apache/Nginx dengan PHP-FPM

5. Setup SSL certificate untuk HTTPS

6. Backup database secara berkala

## Support
Jika ada masalah, silakan hubungi administrator sistem.
