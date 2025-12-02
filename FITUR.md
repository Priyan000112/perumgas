# Daftar Fitur Sistem RT/RW Management

## Frontend (Untuk Warga)

### 1. Halaman Landing Page
- Hero section dengan sambutan
- Visi misi RT/RW
- Info kegiatan terbaru
- Berita terbaru
- Navigasi mudah

### 2. Berita & Pengumuman
- Lihat semua berita dan pengumuman
- Filter berdasarkan kategori
- Detail berita lengkap dengan gambar
- Tanggal publikasi

### 3. Laporan Keuangan (Read Only)
- Lihat laporan keuangan bulanan
- Lihat laporan keuangan tahunan
- Detail pemasukan dan pengeluaran
- Saldo awal dan akhir
- Download lampiran (jika ada)

### 4. Kegiatan RT/RW
- Lihat kegiatan mendatang
- Lihat kegiatan yang sedang berlangsung
- Lihat kegiatan yang sudah selesai
- Detail kegiatan dengan lokasi dan waktu
- Gambar kegiatan

### 5. Form Pengajuan Surat
- Surat Domisili
- Surat Pengantar RT/RW
- Surat Keterangan Lainnya
- Input keperluan dan keterangan
- Nomor surat otomatis

### 6. Status Pengajuan Surat
- Lihat status pengajuan (Pending/Disetujui/Ditolak)
- Download surat yang sudah disetujui (PDF)
- Lihat catatan dari admin
- Riwayat pengajuan

### 7. Autentikasi
- Login untuk warga
- Register akun baru
- Logout

## Backend (Dashboard Admin)

### 1. Dashboard
- Statistik total warga
- Statistik surat pending
- Statistik surat selesai
- Statistik kegiatan aktif
- Daftar pengajuan surat terbaru

### 2. Kelola Berita/Pengumuman
- Tambah berita baru
- Edit berita
- Hapus berita
- Upload gambar
- Publish/Draft
- Kategori: Berita atau Pengumuman

### 3. Kelola Laporan Keuangan
- Tambah laporan bulanan/tahunan
- Edit laporan
- Hapus laporan
- Input saldo awal, pemasukan, pengeluaran
- Hitung saldo akhir otomatis
- Upload file lampiran (PDF/Excel)
- Keterangan detail

### 4. Kelola Kegiatan
- Tambah kegiatan baru
- Edit kegiatan
- Hapus kegiatan
- Upload gambar kegiatan
- Set tanggal mulai dan selesai
- Set lokasi
- Status: Akan Datang/Berlangsung/Selesai

### 5. Kelola Pengajuan Surat
- Lihat semua pengajuan
- Detail pengajuan dengan data pemohon lengkap
- Setujui pengajuan (dengan catatan opsional)
- Tolak pengajuan (dengan alasan wajib)
- Cetak surat ke PDF
- Filter berdasarkan status

### 6. Manajemen User Warga
- Tambah user warga baru
- Edit data warga
- Hapus user
- Data lengkap: NIK, No. KK, Alamat, Telepon
- Reset password

### 7. Cetak Surat PDF
- Template surat profesional
- Data pemohon lengkap
- Nomor surat otomatis
- Tanda tangan digital
- Format A4

## Fitur Keamanan

1. Autentikasi Laravel Breeze
2. Middleware untuk admin
3. Validasi form lengkap
4. CSRF Protection
5. Password hashing
6. Role-based access (Admin & User)

## Fitur Teknis

1. Responsive design (Bootstrap 5)
2. Upload gambar untuk berita dan kegiatan
3. Upload file lampiran untuk laporan keuangan
4. Generate PDF dengan DomPDF
5. Pagination untuk semua list
6. Flash messages untuk feedback
7. Soft delete (bisa diaktifkan)
8. Timestamps otomatis
9. Slug otomatis untuk berita
10. Nomor surat otomatis dengan format: XXXX/RT-RW/MMM/YYYY

## Database Schema

### Users
- id, name, email, password, role, nik, no_kk, alamat, no_telepon

### Berita
- id, judul, slug, konten, gambar, kategori, is_published, created_by

### Laporan Keuangan
- id, judul, periode, bulan, tahun, saldo_awal, pemasukan, pengeluaran, saldo_akhir, keterangan, file_lampiran, created_by

### Kegiatan
- id, nama_kegiatan, deskripsi, tanggal_mulai, tanggal_selesai, lokasi, gambar, status, created_by

### Pengajuan Surat
- id, nomor_surat, user_id, jenis_surat, keperluan, keterangan, status, catatan_admin, tanggal_disetujui, disetujui_oleh

## Pengembangan Selanjutnya (Opsional)

1. Notifikasi email/WhatsApp
2. Export laporan ke Excel
3. Galeri foto kegiatan
4. Forum diskusi warga
5. Pembayaran iuran online
6. Absensi kegiatan
7. Voting online
8. Pengaduan warga
9. Jadwal ronda
10. Data inventaris RT/RW
