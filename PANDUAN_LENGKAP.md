# Panduan Lengkap Sistem RT/RW Management

## Daftar Isi
1. [Pengenalan](#pengenalan)
2. [Instalasi](#instalasi)
3. [Konfigurasi](#konfigurasi)
4. [Penggunaan](#penggunaan)
5. [Troubleshooting](#troubleshooting)
6. [FAQ](#faq)

---

## Pengenalan

Sistem RT/RW Management adalah aplikasi web berbasis Laravel untuk memudahkan administrasi RT/RW, meliputi:
- Manajemen berita & pengumuman
- Transparansi laporan keuangan
- Informasi kegiatan
- Pengajuan surat online
- Manajemen data warga

### Teknologi yang Digunakan
- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Bootstrap 5, Blade Template
- **Database**: MySQL/MariaDB
- **PDF Generator**: DomPDF
- **Autentikasi**: Laravel Breeze

---

## Instalasi

### Persyaratan Sistem
- PHP >= 8.2
- Composer
- MySQL/MariaDB >= 5.7
- Node.js >= 18
- NPM >= 9

### Langkah Instalasi

#### 1. Download/Clone Project
```bash
# Jika dari Git
git clone [repository-url]
cd rt-rw-management

# Atau extract ZIP file
```

#### 2. Install Dependencies PHP
```bash
composer install
```

#### 3. Setup Environment
```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

Edit `.env`:
```env
APP_NAME="RT/RW Management"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rt_rw_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 4. Generate Application Key
```bash
php artisan key:generate
```

#### 5. Buat Database
```sql
CREATE DATABASE rt_rw_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 6. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
```

#### 7. Install Laravel Breeze
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

#### 8. Install DomPDF
```bash
composer require barryvdh/laravel-dompdf
```

Publish config:
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

#### 9. Install & Build Assets
```bash
npm install
npm run build
```

#### 10. Create Storage Link
```bash
php artisan storage:link
```

#### 11. Set Permissions (Linux/Mac)
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

#### 12. Jalankan Server
```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

---

## Konfigurasi

### Konfigurasi Database
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rt_rw_management
DB_USERNAME=root
DB_PASSWORD=
```

### Konfigurasi Email (Opsional)
Untuk notifikasi email:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Konfigurasi Upload File
Edit `config/filesystems.php` jika perlu mengubah lokasi storage.

Default max upload: 2MB untuk gambar, 5MB untuk dokumen.

Untuk mengubah, edit `php.ini`:
```ini
upload_max_filesize = 10M
post_max_size = 10M
```

---

## Penggunaan

### Login Akun Default

#### Admin
- Email: `admin@rtrw.com`
- Password: `password`
- Akses: Dashboard admin penuh

#### Warga
- Email: `warga@test.com`
- Password: `password`
- Akses: Fitur warga (pengajuan surat, dll)

**PENTING**: Ubah password default setelah login pertama!

### Fitur Warga

#### 1. Registrasi
- Buka `/register`
- Isi form dengan data lengkap
- Klik "Daftar"

#### 2. Melihat Berita
- Buka `/berita`
- Klik berita untuk detail

#### 3. Melihat Laporan Keuangan
- Buka `/laporan-keuangan`
- Klik "Detail" untuk rincian

#### 4. Melihat Kegiatan
- Buka `/kegiatan`
- Filter berdasarkan status

#### 5. Mengajukan Surat
- Login terlebih dahulu
- Buka `/pengajuan-surat/create`
- Pilih jenis surat
- Isi form
- Submit

#### 6. Cek Status Surat
- Login terlebih dahulu
- Buka `/pengajuan-surat/status`
- Download PDF jika sudah disetujui

### Fitur Admin

#### 1. Dashboard
- Lihat statistik
- Monitor pengajuan terbaru

#### 2. Kelola Berita
- CRUD berita/pengumuman
- Upload gambar
- Publish/draft

#### 3. Kelola Laporan Keuangan
- Input laporan bulanan/tahunan
- Upload lampiran
- Saldo otomatis terhitung

#### 4. Kelola Kegiatan
- CRUD kegiatan
- Upload gambar
- Set status

#### 5. Proses Pengajuan Surat
- Lihat detail pengajuan
- Approve/reject
- Cetak PDF

#### 6. Kelola User
- CRUD user warga
- Reset password
- Lihat data lengkap

---

## Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
```

### Error: Storage link
```bash
php artisan storage:link
```

### Error: Permission denied
```bash
# Linux/Mac
sudo chmod -R 775 storage
sudo chmod -R 775 bootstrap/cache
sudo chown -R www-data:www-data storage
sudo chown -R www-data:www-data bootstrap/cache
```

### Error: Migration
```bash
# Reset database
php artisan migrate:fresh --seed
```

### Error: 500 Internal Server Error
1. Check `.env` configuration
2. Check file permissions
3. Check error log: `storage/logs/laravel.log`
4. Enable debug: `APP_DEBUG=true` in `.env`

### Error: Upload file gagal
1. Check folder permissions
2. Check `php.ini` upload limits
3. Check storage link: `php artisan storage:link`

### Error: PDF tidak generate
1. Check DomPDF installed: `composer show barryvdh/laravel-dompdf`
2. Clear cache: `php artisan config:clear`
3. Check storage permissions

---

## FAQ

### Q: Bagaimana cara mengubah password admin?
A: Login sebagai admin, lalu edit di menu "Manajemen User" atau langsung di database.

### Q: Bagaimana cara backup database?
A: 
```bash
# Export
mysqldump -u root -p rt_rw_management > backup.sql

# Import
mysql -u root -p rt_rw_management < backup.sql
```

### Q: Bagaimana cara menambah admin baru?
A: Edit langsung di database, ubah field `role` menjadi `admin`.

### Q: Bagaimana cara custom template surat?
A: Edit file `resources/views/backend/pengajuan-surat/pdf.blade.php`

### Q: Bagaimana cara deploy ke hosting?
A: 
1. Upload semua file ke hosting
2. Set document root ke folder `public`
3. Import database
4. Edit `.env` sesuai hosting
5. Run: `php artisan config:cache`
6. Run: `php artisan route:cache`
7. Run: `php artisan view:cache`
8. Set permissions untuk `storage` dan `bootstrap/cache`

### Q: Bagaimana cara menambah fitur baru?
A: 
1. Buat migration untuk table baru
2. Buat model
3. Buat controller
4. Buat routes
5. Buat views
6. Test fitur

### Q: Apakah bisa multi RT/RW?
A: Saat ini untuk single RT/RW. Untuk multi RT/RW perlu modifikasi database dan logic.

### Q: Bagaimana cara menambah jenis surat?
A: Edit enum di migration `pengajuan_surat` dan tambahkan di form.

### Q: Apakah ada mobile app?
A: Belum ada. Website sudah responsive untuk mobile.

### Q: Bagaimana cara export laporan ke Excel?
A: Bisa install package `maatwebsite/excel` dan buat export controller.

---

## Kontak & Support

Untuk pertanyaan lebih lanjut atau bantuan teknis, hubungi:
- Email: [email-admin]
- WhatsApp: [nomor-admin]

---

## Lisensi

MIT License - Bebas digunakan dan dimodifikasi.

---

## Credits

Dibuat dengan Laravel Framework
- Laravel: https://laravel.com
- Bootstrap: https://getbootstrap.com
- DomPDF: https://github.com/barryvdh/laravel-dompdf

---

**Terima kasih telah menggunakan Sistem RT/RW Management!**
