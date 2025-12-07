# Setup Cloudinary untuk Railway

## Masalah
Gambar yang diupload di Railway hilang setelah redeploy karena Railway menggunakan **ephemeral storage** (penyimpanan sementara).

## Solusi
Menggunakan **Cloudinary** untuk menyimpan gambar di cloud secara permanen.

---

## Langkah Setup

### 1. Pastikan Package Sudah Terinstall
Package `cloudinary-labs/cloudinary-laravel` sudah ada di `composer.json`. Railway akan otomatis menginstallnya saat deploy.

### 2. Tambahkan Environment Variables di Railway

Buka Railway Dashboard → Service "test" → Tab "Variables" → Tambahkan 3 variabel ini:

```
CLOUDINARY_CLOUD_NAME=ddrkffh2g
CLOUDINARY_API_KEY=224766973893577
CLOUDINARY_API_SECRET=X54dG8fxmlb31...
```

**PENTING:** Ganti `X54dG8fxmlb31...` dengan API Secret lengkap dari akun Cloudinary kamu!

### 3. Cara Mendapatkan Cloudinary Credentials

1. Login ke https://cloudinary.com
2. Dashboard → Account Details
3. Copy:
   - **Cloud Name**: ddrkffh2g
   - **API Key**: 224766973893577
   - **API Secret**: (klik "Show" untuk melihat)

### 4. Redeploy Railway

Setelah menambahkan environment variables:
1. Klik "Deploy" atau push ke GitHub
2. Railway akan otomatis redeploy dengan konfigurasi Cloudinary

---

## Cara Kerja

### Upload Gambar
Ketika admin upload gambar berita/kegiatan:
1. **Prioritas 1**: Upload ke Cloudinary (folder `rtrw/berita` atau `rtrw/kegiatan`)
2. **Fallback**: Jika Cloudinary gagal, simpan ke local storage

### Tampilkan Gambar
View files sudah diupdate untuk mendeteksi:
- **Cloudinary URL**: Dimulai dengan `http` → langsung tampilkan
- **Local Path**: Tidak dimulai dengan `http` → tambahkan `asset('storage/')`

---

## Testing

### Di Laragon (Local)
1. Tambahkan Cloudinary credentials ke `.env`:
   ```
   CLOUDINARY_CLOUD_NAME=ddrkffh2g
   CLOUDINARY_API_KEY=224766973893577
   CLOUDINARY_API_SECRET=X54dG8fxmlb31...
   ```
2. Restart server: `php artisan serve`
3. Upload gambar baru → akan tersimpan di Cloudinary
4. Cek di Cloudinary Dashboard → Media Library

### Di Railway
1. Set environment variables (langkah 2 di atas)
2. Redeploy
3. Login sebagai admin: `admin@rtrw.com` / `password`
4. Upload gambar baru
5. Gambar akan tersimpan di Cloudinary dan tetap ada setelah redeploy

---

## Troubleshooting

### Error: "Trying to access array offset on value of type null"
**Penyebab**: Environment variables Cloudinary belum diset

**Solusi**:
1. Pastikan 3 variabel sudah ditambahkan di Railway
2. Redeploy Railway
3. Cek logs: Railway Dashboard → Service "test" → Tab "Deployments" → Klik deployment terbaru → "View Logs"

### Gambar Lama Tidak Muncul
**Penyebab**: Gambar lama masih menggunakan local storage yang sudah hilang

**Solusi**:
1. Upload ulang gambar untuk berita/kegiatan yang gambarnya hilang
2. Gambar baru akan otomatis tersimpan di Cloudinary

### Cloudinary Upload Gagal
**Penyebab**: Credentials salah atau quota habis

**Solusi**:
1. Cek credentials di Cloudinary Dashboard
2. Cek quota: Free plan = 25 GB storage, 25 GB bandwidth/bulan
3. Jika gagal, sistem akan otomatis fallback ke local storage

---

## File yang Sudah Diupdate

### Controllers (Upload ke Cloudinary)
- `app/Http/Controllers/Backend/BeritaController.php`
- `app/Http/Controllers/Backend/KegiatanController.php`

### Views (Tampilkan dari Cloudinary atau Local)
- `resources/views/frontend/home.blade.php`
- `resources/views/frontend/berita/index.blade.php`
- `resources/views/frontend/berita/show.blade.php`
- `resources/views/frontend/kegiatan/index.blade.php`
- `resources/views/frontend/kegiatan/show.blade.php`

### Environment
- `.env` (local) - sudah ditambahkan Cloudinary credentials
- Railway Variables - **PERLU DITAMBAHKAN MANUAL**

---

## Catatan Penting

1. **API Secret**: Jangan share API Secret di public repository!
2. **Free Plan Limits**: 
   - Storage: 25 GB
   - Bandwidth: 25 GB/bulan
   - Transformations: 25,000/bulan
3. **Folder Structure**: 
   - Berita: `rtrw/berita/`
   - Kegiatan: `rtrw/kegiatan/`
4. **Fallback**: Jika Cloudinary gagal, gambar tetap tersimpan di local (tapi akan hilang saat redeploy)

---

## Next Steps

1. ✅ Package sudah terinstall
2. ✅ Controllers sudah diupdate
3. ✅ Views sudah diupdate
4. ✅ Local .env sudah diupdate
5. ⏳ **TAMBAHKAN ENVIRONMENT VARIABLES DI RAILWAY**
6. ⏳ **REDEPLOY RAILWAY**
7. ⏳ **TEST UPLOAD GAMBAR**

Setelah langkah 5-7 selesai, masalah gambar hilang akan teratasi! 🎉
