# Struktur Project RT/RW Management

```
rt-rw-management/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   └── RegisteredUserController.php
│   │   │   ├── Frontend/
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── BeritaController.php
│   │   │   │   ├── LaporanKeuanganController.php
│   │   │   │   ├── KegiatanController.php
│   │   │   │   └── PengajuanSuratController.php
│   │   │   └── Backend/
│   │   │       ├── DashboardController.php
│   │   │       ├── BeritaController.php
│   │   │       ├── LaporanKeuanganController.php
│   │   │       ├── KegiatanController.php
│   │   │       ├── PengajuanSuratController.php
│   │   │       └── UserController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Berita.php
│       ├── LaporanKeuangan.php
│       ├── Kegiatan.php
│       └── PengajuanSurat.php
│
├── bootstrap/
│   └── app.php
│
├── config/
│   └── dompdf.php
│
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_02_000000_create_berita_table.php
│   │   ├── 2024_01_03_000000_create_laporan_keuangan_table.php
│   │   ├── 2024_01_04_000000_create_kegiatan_table.php
│   │   └── 2024_01_05_000000_create_pengajuan_surat_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── public/
│   └── index.php
│
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── frontend/
│       │   ├── layouts/
│       │   │   └── app.blade.php
│       │   ├── berita/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── laporan-keuangan/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── kegiatan/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── pengajuan-surat/
│       │   │   ├── create.blade.php
│       │   │   └── status.blade.php
│       │   └── home.blade.php
│       └── backend/
│           ├── layouts/
│           │   └── app.blade.php
│           ├── berita/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           ├── laporan-keuangan/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           ├── kegiatan/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           ├── pengajuan-surat/
│           │   ├── index.blade.php
│           │   ├── show.blade.php
│           │   └── pdf.blade.php
│           ├── users/
│           │   ├── index.blade.php
│           │   ├── create.blade.php
│           │   └── edit.blade.php
│           └── dashboard.blade.php
│
├── routes/
│   ├── api.php
│   ├── auth.php
│   ├── console.php
│   └── web.php
│
├── storage/
│   ├── app/
│   │   └── public/
│   │       ├── berita/
│   │       ├── kegiatan/
│   │       └── laporan/
│   ├── framework/
│   └── logs/
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── vite.config.js
├── README.md
├── INSTALASI.md
├── FITUR.md
├── CARA_PAKAI.md
└── STRUKTUR_PROJECT.md
```

## Penjelasan Struktur

### app/
Berisi logic aplikasi

#### Http/Controllers/
- **Auth/**: Controller untuk autentikasi (login, register)
- **Frontend/**: Controller untuk halaman publik/warga
- **Backend/**: Controller untuk dashboard admin

#### Models/
Berisi model Eloquent untuk database

#### Middleware/
Berisi middleware custom (AdminMiddleware)

### database/
#### migrations/
File-file migration untuk membuat tabel database

#### seeders/
File seeder untuk data awal (admin & sample data)

### resources/
#### views/
Semua file Blade template

- **auth/**: Halaman login & register
- **frontend/**: Halaman untuk warga
- **backend/**: Halaman dashboard admin

#### css/ & js/
Asset CSS dan JavaScript

### routes/
File routing aplikasi

- **web.php**: Route untuk web
- **api.php**: Route untuk API
- **auth.php**: Route untuk autentikasi
- **console.php**: Route untuk command

### public/
Folder public yang bisa diakses browser

### storage/
Folder untuk menyimpan file upload dan cache

### config/
File konfigurasi aplikasi

## File Penting

- **.env**: Konfigurasi environment (database, dll)
- **composer.json**: Dependencies PHP
- **package.json**: Dependencies JavaScript
- **artisan**: CLI Laravel
- **README.md**: Dokumentasi utama
- **INSTALASI.md**: Panduan instalasi
- **FITUR.md**: Daftar fitur lengkap
- **CARA_PAKAI.md**: Panduan penggunaan

## Folder yang Perlu Permission Write

- storage/
- bootstrap/cache/
- public/storage/ (setelah storage:link)

## Database Tables

1. **users** - Data user (admin & warga)
2. **berita** - Berita & pengumuman
3. **laporan_keuangan** - Laporan keuangan
4. **kegiatan** - Kegiatan RT/RW
5. **pengajuan_surat** - Pengajuan surat dari warga
6. **password_reset_tokens** - Token reset password
7. **sessions** - Session data

## Routes Utama

### Frontend
- `/` - Home
- `/berita` - Daftar berita
- `/laporan-keuangan` - Daftar laporan keuangan
- `/kegiatan` - Daftar kegiatan
- `/pengajuan-surat/create` - Form pengajuan surat
- `/pengajuan-surat/status` - Status pengajuan
- `/login` - Login
- `/register` - Register

### Backend (Admin)
- `/backend/dashboard` - Dashboard admin
- `/backend/berita` - Kelola berita
- `/backend/laporan-keuangan` - Kelola laporan keuangan
- `/backend/kegiatan` - Kelola kegiatan
- `/backend/pengajuan-surat` - Kelola pengajuan surat
- `/backend/users` - Kelola user warga
