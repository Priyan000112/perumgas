# Deploy Uptime Kuma di Railway (Gratis)

## Cara Deploy Uptime Kuma di Railway

### Opsi 1: Deploy dari Template (Paling Gampang!)

1. **Buka link ini:**
   ```
   https://railway.app/template/uptime-kuma
   ```
   
2. **Klik "Deploy Now"**

3. **Login Railway** (pakai GitHub atau email)

4. **Klik "Deploy"** - Selesai! Tunggu 2-3 menit

5. **Generate Domain:**
   - Setelah deploy selesai, masuk ke service
   - Tab **"Settings"**
   - Scroll ke **"Networking"**
   - Klik **"Generate Domain"**
   - Dapat URL: `https://uptime-kuma-production-xxxx.up.railway.app`

6. **Akses Uptime Kuma:**
   - Buka URL yang di-generate
   - Setup admin username & password

---

### Opsi 2: Deploy Manual dari Docker Image

#### Step 1: Login Railway
1. Buka https://railway.app
2. Login pakai GitHub atau email

#### Step 2: Create New Project
1. Klik **"New Project"**
2. Pilih **"Deploy from Docker Image"**

#### Step 3: Konfigurasi
**Docker Image:**
```
louislam/uptime-kuma:1
```

**Service Name:** (opsional)
```
uptime-kuma
```

#### Step 4: Add Volume (PENTING!)
1. Setelah service dibuat, masuk ke service
2. Tab **"Variables"**
3. Klik **"New Variable"**
4. Atau langsung ke tab **"Data"**
5. Klik **"New Volume"**
   - **Mount Path:** `/app/data`

#### Step 5: Generate Domain
1. Tab **"Settings"**
2. Scroll ke **"Networking"**
3. Klik **"Generate Domain"**

#### Step 6: Deploy
Railway akan auto-deploy. Tunggu 2-3 menit sampai status jadi **"Active"**.

---

### Opsi 3: Deploy via Railway CLI (Tanpa GitHub)

#### Install Railway CLI:
```bash
npm i -g @railway/cli
```

#### Login:
```bash
railway login
```

#### Buat project baru:
```bash
railway init
```

#### Deploy Uptime Kuma:
```bash
railway run docker run -d -p 3001:3001 -v uptime-kuma:/app/data louislam/uptime-kuma:1
```

#### Generate domain:
```bash
railway domain
```

---

## Catatan Penting

### Free Tier Railway:
- **$5 credit gratis** setiap bulan
- **500 jam execution** per bulan
- **100GB bandwidth**
- **1GB RAM** per service
- **Persistent storage** included

### Estimasi Usage:
Uptime Kuma 24/7 = ~720 jam/bulan
Dengan free tier 500 jam = **~20 hari** bisa jalan non-stop
Atau pakai on-demand (sleep saat idle) bisa lebih hemat

### Tips Hemat Credit:
1. **Enable sleep mode** - Service sleep saat idle
2. **Monitor usage** - Cek dashboard Railway
3. **Upgrade ke Hobby plan** ($5/bulan) kalau butuh 24/7

---

## Troubleshooting

### Service tidak bisa diakses:
- Pastikan domain sudah di-generate
- Cek logs di tab "Deployments"
- Pastikan volume sudah di-mount ke `/app/data`

### Data hilang setelah restart:
- Pastikan volume persistent sudah di-setup
- Mount path harus `/app/data`

### Service sering restart:
- Cek memory usage (max 1GB di free tier)
- Upgrade ke Hobby plan kalau perlu

---

## Rekomendasi

**Pakai Opsi 1 (Template)** - Paling gampang, tinggal klik deploy!

Link template: https://railway.app/template/uptime-kuma

Semua konfigurasi (volume, port, dll) udah di-setup otomatis.

---

## Selesai!

Uptime Kuma kamu sekarang jalan di Railway. Tinggal setup monitoring untuk website/API yang mau dipantau.
