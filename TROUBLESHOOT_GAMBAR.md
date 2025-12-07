# Troubleshooting: Gambar Tidak Muncul di Railway

## Masalah
Gambar yang diupload tidak muncul atau error saat upload di Railway.

---

## Checklist Solusi

### ✅ 1. Pastikan Environment Variables Sudah Diset di Railway

**Langkah:**
1. Login ke https://railway.app
2. Pilih project kamu
3. Klik service (biasanya nama "test" atau "web")
4. Klik tab **"Variables"**
5. Pastikan ada 3 variabel ini:

```
CLOUDINARY_CLOUD_NAME=ddrkffh2g
CLOUDINARY_API_KEY=224766973893577
CLOUDINARY_API_SECRET=(harus lengkap, bukan X54dG8fxmlb31)
```

**Cara Mendapatkan API Secret Lengkap:**
1. Login ke https://cloudinary.com
2. Dashboard → Klik icon **mata** di sebelah "API Secret"
3. Copy API Secret lengkap (biasanya 27 karakter)
4. Paste ke Railway variable `CLOUDINARY_API_SECRET`

---

### ✅ 2. Cek Railway Logs untuk Error

**Langkah:**
1. Railway Dashboard → Service kamu
2. Klik tab **"Deployments"**
3. Klik deployment terbaru
4. Klik **"View Logs"**
5. Cari error message saat upload gambar

**Error yang Mungkin Muncul:**

#### Error: "Trying to access array offset on value of type null"
**Penyebab:** Environment variables belum diset atau salah

**Solusi:**
- Pastikan 3 variabel Cloudinary sudah ada di Railway
- Redeploy setelah menambahkan variabel

#### Error: "Invalid signature"
**Penyebab:** API Secret salah atau tidak lengkap

**Solusi:**
- Cek lagi API Secret di Cloudinary Dashboard
- Update di Railway Variables
- Redeploy

#### Error: "Upload failed"
**Penyebab:** Quota Cloudinary habis atau network issue

**Solusi:**
- Cek quota di Cloudinary Dashboard (Free: 25GB/bulan)
- Tunggu beberapa saat dan coba lagi

---

### ✅ 3. Test Upload Gambar Baru

Setelah set environment variables:

1. **Redeploy Railway** (otomatis atau manual)
2. **Tunggu deployment selesai** (cek status di tab Deployments)
3. **Login sebagai admin:**
   - URL: `https://your-app.railway.app/admin/login`
   - Email: `admin@rtrw.com`
   - Password: `password`
4. **Upload gambar baru:**
   - Klik menu "Berita" atau "Kegiatan"
   - Klik "Tambah Berita" atau "Tambah Kegiatan"
   - Upload gambar (max 2MB, format: JPG/PNG/GIF)
   - Klik "Simpan"
5. **Cek URL gambar:**
   - Buka halaman berita/kegiatan
   - Klik kanan pada gambar → "Copy Image Address"
   - URL harus dimulai dengan: `https://res.cloudinary.com/ddrkffh2g/...`

---

### ✅ 4. Gambar Lama Tidak Muncul?

**Penyebab:** Gambar lama masih menggunakan local storage yang sudah hilang saat redeploy.

**Solusi:**
1. Edit berita/kegiatan yang gambarnya hilang
2. Upload ulang gambar
3. Simpan
4. Gambar baru akan tersimpan di Cloudinary (permanent)

---

## Cara Cek Apakah Cloudinary Sudah Aktif

### Test di Browser Console

1. Buka website Railway kamu
2. Tekan F12 (Developer Tools)
3. Tab "Console"
4. Upload gambar baru
5. Lihat network request:
   - ✅ **Berhasil:** Ada request ke `api.cloudinary.com`
   - ❌ **Gagal:** Tidak ada request atau error 401/403

### Test Manual Upload

Coba upload gambar kecil (< 100KB) untuk test:
1. Login admin
2. Tambah berita test
3. Upload gambar
4. Jika berhasil, gambar akan muncul langsung
5. Cek URL gambar (harus Cloudinary)

---

## Alternatif: Pakai URL Gambar Eksternal

Jika Cloudinary masih bermasalah, bisa pakai URL gambar dari internet:

### Cara 1: Upload ke Cloudinary Manual
1. Login ke https://cloudinary.com
2. Media Library → Upload
3. Upload gambar
4. Copy URL gambar
5. Paste URL ke form berita/kegiatan (jangan upload file, langsung isi URL di database)

### Cara 2: Pakai Gambar dari Unsplash/Pexels
1. Cari gambar di https://unsplash.com atau https://pexels.com
2. Copy URL gambar
3. Edit database langsung:
   ```sql
   UPDATE berita SET gambar = 'https://images.unsplash.com/photo-xxx' WHERE id = 1;
   ```

---

## Cek Status Cloudinary

### Di Railway Logs
Cari log ini saat upload:
```
✅ Berhasil: "Uploaded to Cloudinary: https://res.cloudinary.com/..."
❌ Gagal: "Cloudinary upload failed, using local storage"
```

### Di Cloudinary Dashboard
1. Login ke https://cloudinary.com
2. Media Library
3. Cek folder `rtrw/berita` dan `rtrw/kegiatan`
4. Gambar yang berhasil diupload akan muncul di sini

---

## Masih Error?

Kirim informasi ini:

1. **Error message lengkap** dari Railway Logs
2. **Screenshot** saat upload gambar
3. **URL gambar** yang tidak muncul
4. **Environment variables** di Railway (jangan share API Secret!)

Format:
```
Error: [copy paste error message]
URL Gambar: [URL yang tidak muncul]
Variables: 
- CLOUDINARY_CLOUD_NAME: [ada/tidak ada]
- CLOUDINARY_API_KEY: [ada/tidak ada]
- CLOUDINARY_API_SECRET: [ada/tidak ada]
```

---

## Tips

1. **Jangan upload gambar terlalu besar** (max 2MB)
2. **Format yang didukung:** JPG, PNG, GIF
3. **Cloudinary Free Plan:** 25GB storage, 25GB bandwidth/bulan
4. **Backup gambar penting** sebelum redeploy
5. **Test di local dulu** sebelum deploy ke Railway

---

## Quick Fix

Jika masih tidak bisa, coba ini:

```bash
# 1. Cek apakah package terinstall
composer show cloudinary-labs/cloudinary-laravel

# 2. Clear cache
php artisan config:clear
php artisan cache:clear

# 3. Test Cloudinary connection (buat file test)
php artisan tinker
>>> \CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary::upload('path/to/test.jpg');
```

Jika error muncul, copy paste error messagenya untuk troubleshooting lebih lanjut.
