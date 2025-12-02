# Quick Start - RT/RW Management

## Cara Tercepat (Pakai Script Otomatis)

### 1. Setup Database
Di Laragon, buka **HeidiSQL** atau **MySQL**:
```sql
CREATE DATABASE rt_rw_management;
```

Atau import file `setup-database.sql`

### 2. Jalankan Script Install
Di terminal Laragon (Cmder), jalankan:
```bash
install.bat
```

Script akan otomatis:
- Install semua dependencies
- Setup environment
- Generate key
- Install Breeze & DomPDF
- Build assets
- Jalankan migration & seeder

### 3. Jalankan Server
```bash
php artisan serve
```

Buka browser: `http://localhost:8000`

---

## Cara Manual (Step by Step)

Jika script otomatis gagal, jalankan manual:

```bash
# 1. Install dependencies
composer install

# 2. Copy environment
copy .env.example .env

# 3. Generate key
php artisan key:generate

# 4. Edit .env (sesuaikan database)
# DB_DATABASE=rt_rw_management
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Buat database di MySQL
# CREATE DATABASE rt_rw_management;

# 6. Install Breeze
composer require laravel/breeze --dev
php artisan breeze:install blade

# 7. Install DomPDF
composer require barryvdh/laravel-dompdf

# 8. Install & build assets
npm install
npm run build

# 9. Storage link
php artisan storage:link

# 10. Migration
php artisan migrate --seed

# 11. Jalankan server
php artisan serve
```

---

## Login Default

### Admin
- Email: `admin@rtrw.com`
- Password: `password`
- Akses: Dashboard admin penuh

### Warga
- Email: `warga@test.com`
- Password: `password`
- Akses: Fitur warga

---

## Troubleshooting

### Error: "Database connection failed"
1. Pastikan MySQL di Laragon sudah running
2. Cek konfigurasi di `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=rt_rw_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Pastikan database sudah dibuat

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "npm not found"
Restart terminal Laragon atau tambahkan Node.js ke PATH

### Error: "Port 8000 already in use"
```bash
php artisan serve --port=8001
```

---

## Akses Langsung via Laragon

Jika pakai Laragon, bisa akses langsung tanpa `php artisan serve`:

1. Pindahkan folder project ke `C:\laragon\www\`
2. Akses via: `http://project.test` atau `http://localhost/project/public`

---

## Fitur Utama

### Frontend (Warga)
- ✅ Landing page
- ✅ Berita & pengumuman
- ✅ Laporan keuangan
- ✅ Kegiatan RT/RW
- ✅ Pengajuan surat online
- ✅ Cek status surat

### Backend (Admin)
- ✅ Dashboard statistik
- ✅ CRUD berita
- ✅ CRUD laporan keuangan
- ✅ CRUD kegiatan
- ✅ Approve/reject surat
- ✅ Cetak surat PDF
- ✅ Manajemen user warga

---

## Next Steps

1. Login sebagai admin
2. Ubah password default
3. Tambah berita/pengumuman
4. Input laporan keuangan
5. Buat kegiatan
6. Test pengajuan surat

---

## Dokumentasi Lengkap

- `README.md` - Overview project
- `INSTALASI.md` - Panduan instalasi detail
- `CARA_PAKAI.md` - Cara menggunakan sistem
- `FITUR.md` - Daftar fitur lengkap
- `PANDUAN_LENGKAP.md` - Dokumentasi lengkap

---

**Selamat menggunakan Sistem RT/RW Management!** 🎉
