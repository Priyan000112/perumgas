# 🚀 Panduan Deploy ke Railway

## Persiapan

### 1. Install Git (jika belum)
Download dari: https://git-scm.com/download/win

### 2. Buat Akun Railway
- Buka https://railway.app
- Sign up dengan GitHub (recommended)

### 3. Install Railway CLI (Optional)
```bash
npm i -g @railway/cli
```

---

## Langkah Deploy

### **Metode 1: Deploy via GitHub (Recommended)**

#### A. Push Project ke GitHub

1. **Buat Repository di GitHub**
   - Buka https://github.com/new
   - Nama: `rt-rw-management`
   - Set ke Private
   - Jangan centang "Initialize with README"
   - Klik "Create repository"

2. **Push Code ke GitHub**
   Buka terminal di folder project, jalankan:
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/USERNAME/rt-rw-management.git
   git push -u origin main
   ```
   
   Ganti `USERNAME` dengan username GitHub kamu.

#### B. Deploy di Railway

1. **Buka Railway Dashboard**
   - Login ke https://railway.app
   - Klik "New Project"

2. **Deploy from GitHub**
   - Pilih "Deploy from GitHub repo"
   - Pilih repository `rt-rw-management`
   - Klik "Deploy Now"

3. **Tambah Database MySQL**
   - Di project Railway, klik "New"
   - Pilih "Database" → "Add MySQL"
   - Tunggu sampai database ready

4. **Set Environment Variables**
   - Klik service Laravel kamu
   - Buka tab "Variables"
   - Klik "Raw Editor"
   - Copy paste ini:

```env
APP_NAME="RT/RW Management"
APP_ENV=production
APP_KEY=base64:xMahUhpGYYGDtdCR0wsFT8sFdh3Q65kUodBG8Z5wq4g=
APP_DEBUG=false
APP_URL=https://your-app.up.railway.app

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQL_HOST}}
DB_PORT=${{MySQL.MYSQL_PORT}}
DB_DATABASE=${{MySQL.MYSQL_DATABASE}}
DB_USERNAME=${{MySQL.MYSQL_USER}}
DB_PASSWORD=${{MySQL.MYSQL_PASSWORD}}

SESSION_DRIVER=database
CACHE_DRIVER=database
QUEUE_CONNECTION=database

LOG_CHANNEL=stack
LOG_LEVEL=error
```

5. **Generate APP_KEY Baru**
   Di terminal local:
   ```bash
   php artisan key:generate --show
   ```
   Copy hasilnya dan ganti `APP_KEY` di Railway

6. **Jalankan Migration**
   - Di Railway, buka tab "Settings"
   - Scroll ke "Deploy"
   - Klik "Redeploy"
   - Atau buka terminal Railway dan jalankan:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

7. **Generate Domain**
   - Buka tab "Settings"
   - Scroll ke "Networking"
   - Klik "Generate Domain"
   - Copy URL yang muncul (contoh: `rt-rw-management.up.railway.app`)
   - Update `APP_URL` di Variables dengan URL ini

8. **Akses Website**
   - Buka URL yang sudah di-generate
   - Login dengan:
     - Admin: `admin@rtrw.com` / `password`
     - User: `warga@test.com` / `password`

---

### **Metode 2: Deploy via Railway CLI**

1. **Login Railway**
   ```bash
   railway login
   ```

2. **Init Project**
   ```bash
   railway init
   ```

3. **Link ke Project**
   ```bash
   railway link
   ```

4. **Add MySQL**
   ```bash
   railway add
   ```
   Pilih MySQL

5. **Deploy**
   ```bash
   railway up
   ```

6. **Set Variables**
   ```bash
   railway variables set APP_ENV=production
   railway variables set APP_DEBUG=false
   ```

7. **Run Migration**
   ```bash
   railway run php artisan migrate --force
   railway run php artisan db:seed --force
   ```

---

## Troubleshooting

### Error: "No application encryption key"
```bash
railway run php artisan key:generate --force
```

### Error: Database connection
- Pastikan MySQL service sudah running
- Cek environment variables DB_* sudah benar
- Gunakan reference variables: `${{MySQL.MYSQL_HOST}}`

### Error: 500 Internal Server Error
- Set `APP_DEBUG=true` sementara untuk lihat error
- Cek logs di Railway dashboard
- Pastikan `storage` dan `bootstrap/cache` writable

### Error: Mix/Vite manifest not found
```bash
npm run build
git add public/build
git commit -m "Add build assets"
git push
```

### Website lambat loading
- Jalankan optimize commands:
```bash
railway run php artisan config:cache
railway run php artisan route:cache
railway run php artisan view:cache
```

---

## Update Website

Setiap kali ada perubahan code:

1. **Commit & Push**
   ```bash
   git add .
   git commit -m "Update feature"
   git push
   ```

2. **Railway auto-deploy**
   - Railway akan otomatis detect perubahan
   - Deploy ulang secara otomatis
   - Tunggu 2-3 menit

---

## Tips

✅ **Gunakan GitHub** untuk version control
✅ **Set APP_DEBUG=false** di production
✅ **Backup database** secara berkala
✅ **Monitor logs** di Railway dashboard
✅ **Gunakan cache** untuk performa lebih baik

---

## Biaya Railway

- **Free Tier**: $5 credit/bulan (cukup untuk 1 project kecil)
- **Hobby Plan**: $5/bulan (unlimited projects)
- **Pro Plan**: $20/bulan (untuk production)

---

## Support

Kalau ada masalah:
1. Cek logs di Railway dashboard
2. Baca dokumentasi: https://docs.railway.app
3. Tanya di Discord Railway: https://discord.gg/railway

---

**Selamat! Website kamu sekarang online! 🎉**
