# Instalasi Requirements untuk Menjalankan Laravel

Project Laravel ini membutuhkan beberapa software yang harus diinstall terlebih dahulu di komputer Anda.

## Software yang Dibutuhkan

### 1. PHP (versi 8.2 atau lebih tinggi)
### 2. Composer (PHP Package Manager)
### 3. MySQL/MariaDB (Database)
### 4. Node.js & NPM (untuk compile assets)

---

## Cara Install di Windows

### Opsi 1: Install Manual (Lebih Fleksibel)

#### 1. Install PHP
1. Download PHP 8.2+ dari: https://windows.php.net/download/
2. Pilih "VS16 x64 Thread Safe" ZIP
3. Extract ke `C:\php`
4. Tambahkan `C:\php` ke System PATH:
   - Klik kanan "This PC" > Properties
   - Advanced system settings > Environment Variables
   - Edit "Path" di System variables
   - Tambahkan `C:\php`
5. Copy `php.ini-development` menjadi `php.ini`
6. Edit `php.ini`, aktifkan extensions:
   ```
   extension=curl
   extension=fileinfo
   extension=gd
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=zip
   ```

#### 2. Install Composer
1. Download dari: https://getcomposer.org/download/
2. Jalankan installer `Composer-Setup.exe`
3. Ikuti wizard instalasi
4. Restart Command Prompt/PowerShell

#### 3. Install MySQL
1. Download MySQL Community Server dari: https://dev.mysql.com/downloads/mysql/
2. Atau download XAMPP (sudah include PHP, MySQL, Apache): https://www.apachefriends.org/
3. Install dan jalankan MySQL Server
4. Catat username (default: root) dan password

#### 4. Install Node.js
1. Download dari: https://nodejs.org/
2. Pilih versi LTS (Long Term Support)
3. Jalankan installer
4. Restart Command Prompt/PowerShell

---

### Opsi 2: Install dengan Laragon (Paling Mudah - RECOMMENDED)

**Laragon** adalah paket all-in-one yang sudah include PHP, MySQL, Composer, Node.js

1. Download Laragon Full dari: https://laragon.org/download/
2. Install Laragon
3. Jalankan Laragon
4. Klik "Start All" untuk menjalankan Apache, MySQL, dll
5. Semua sudah siap!

**Keuntungan Laragon:**
- Sudah include semua yang dibutuhkan
- Easy setup
- Auto virtual host
- Bisa switch versi PHP dengan mudah
- Include HeidiSQL untuk manage database

---

### Opsi 3: Install dengan XAMPP

1. Download XAMPP dari: https://www.apachefriends.org/
2. Install XAMPP
3. Jalankan XAMPP Control Panel
4. Start Apache dan MySQL
5. Install Composer secara terpisah (lihat cara di atas)
6. Install Node.js secara terpisah (lihat cara di atas)

---

## Verifikasi Instalasi

Setelah install, buka Command Prompt atau PowerShell dan cek:

```bash
# Cek PHP
php --version
# Output: PHP 8.2.x ...

# Cek Composer
composer --version
# Output: Composer version 2.x.x

# Cek MySQL
mysql --version
# Output: mysql Ver 8.x.x

# Cek Node.js
node --version
# Output: v18.x.x atau v20.x.x

# Cek NPM
npm --version
# Output: 9.x.x atau 10.x.x
```

Jika semua command di atas berhasil, berarti instalasi sudah benar!

---

## Setelah Requirements Terinstall

Jalankan perintah berikut di folder project:

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file
copy .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Buat database di MySQL
# Buka MySQL dan jalankan:
# CREATE DATABASE rt_rw_management;

# 5. Edit .env dan sesuaikan database config
# DB_DATABASE=rt_rw_management
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 6. Jalankan migration
php artisan migrate --seed

# 7. Install Laravel Breeze
composer require laravel/breeze --dev
php artisan breeze:install blade

# 8. Install DomPDF
composer require barryvdh/laravel-dompdf

# 9. Install & build assets
npm install
npm run build

# 10. Create storage link
php artisan storage:link

# 11. Jalankan server
php artisan serve
```

Buka browser: `http://localhost:8000`

---

## Troubleshooting

### Error: "composer not found"
- Restart Command Prompt/PowerShell setelah install Composer
- Pastikan Composer sudah di PATH

### Error: "php not found"
- Pastikan PHP sudah di PATH
- Restart Command Prompt/PowerShell

### Error: "Access denied for user"
- Cek username dan password MySQL di file `.env`
- Pastikan MySQL service sudah running

### Error: "Port 8000 already in use"
- Gunakan port lain: `php artisan serve --port=8001`

---

## Rekomendasi Saya

**Untuk pemula, saya sangat merekomendasikan Laragon** karena:
1. Install sekali, semua sudah siap
2. Tidak perlu konfigurasi rumit
3. Mudah digunakan
4. Include semua tools yang dibutuhkan

Download Laragon: https://laragon.org/download/

Setelah install Laragon, tinggal:
1. Start Laragon
2. Buka terminal di Laragon
3. Jalankan perintah instalasi project di atas

---

## Butuh Bantuan?

Jika masih ada masalah, silakan:
1. Screenshot error yang muncul
2. Cek versi PHP, Composer, Node.js
3. Pastikan semua service (Apache/MySQL) sudah running
