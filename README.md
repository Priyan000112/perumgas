# Sistem Manajemen RT/RW

Aplikasi web untuk administrasi RT/RW dengan fitur lengkap untuk warga dan admin.

## Fitur

### Frontend (Warga)
- Landing page dengan informasi RT/RW
- Berita & Pengumuman
- Laporan Keuangan (read-only)
- Kegiatan RT/RW
- Form Pengajuan Surat (Domisili, Pengantar, Keterangan)
- Status Pengajuan Surat

### Backend (Admin)
- Dashboard dengan statistik
- CRUD Berita/Pengumuman
- CRUD Laporan Keuangan
- CRUD Kegiatan
- Manajemen Pengajuan Surat (Approve/Reject)
- Cetak Surat ke PDF
- Manajemen User Warga

## Teknologi
- Laravel 11
- Bootstrap 5
- MySQL
- DomPDF (untuk generate PDF)
- Laravel Breeze (autentikasi)

## Instalasi

### 1. Clone atau Download Project

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_DATABASE=rt_rw_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
```

### 6. Buat Storage Link
```bash
php artisan storage:link
```

### 7. Install Laravel Breeze (Autentikasi)
```bash
php artisan breeze:install blade
npm install
npm run build
```

### 8. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## Login Default

### Admin
- Email: admin@rtrw.com
- Password: password

### User Warga
- Email: warga@test.com
- Password: password

## Struktur Database

### Tables
- `users` - Data user (admin & warga)
- `berita` - Berita & pengumuman
- `laporan_keuangan` - Laporan keuangan bulanan/tahunan
- `kegiatan` - Kegiatan RT/RW
- `pengajuan_surat` - Pengajuan surat dari warga

## Catatan Penting

1. Pastikan folder `storage` dan `bootstrap/cache` memiliki permission write
2. Untuk production, ubah `APP_ENV=production` dan `APP_DEBUG=false` di `.env`
3. Sesuaikan konfigurasi email di `.env` untuk notifikasi
4. Backup database secara berkala

## Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan:
- Notifikasi email/WhatsApp
- Export laporan ke Excel
- Galeri foto kegiatan
- Forum diskusi warga
- Pembayaran iuran online
- Mobile app

## Lisensi
MIT License
