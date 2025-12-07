# Setup UptimeRobot untuk Monitoring Website

## Kenapa UptimeRobot?

- **Gratis** - 50 monitors, unlimited checks
- **Reliable** - IP mereka trusted, nggak di-block
- **Simple** - Setup 5 menit
- **Multi notifikasi** - Email, SMS, Telegram, Slack, Discord, dll
- **Public status page** - Gratis

---

## Step 1: Daftar UptimeRobot

1. **Buka:** https://uptimerobot.com

2. **Klik "Sign Up Free"**

3. **Isi form:**
   - Email
   - Password
   - Nama

4. **Verifikasi email** (cek inbox)

5. **Login** ke dashboard

---

## Step 2: Tambah Monitor

### A. Klik "Add New Monitor"

### B. Isi Form Monitor:

**Monitor Type:**
```
HTTP(s)
```

**Friendly Name:** (nama monitor)
```
Website Laravel Saya
```

**URL (or IP):**
```
https://domain-website-kamu.com
```

**Monitoring Interval:**
```
5 minutes
```
(Free tier: 5 menit, Paid: 1 menit)

**Monitor Timeout:**
```
30 seconds
```

**HTTP Method:**
```
GET (HEAD)
```
(HEAD lebih ringan, tapi kalau error pakai GET)

**HTTP Auth:**
- Skip kalau website nggak pakai basic auth

**Keyword:**
- Opsional: Cek apakah ada keyword tertentu di response
- Contoh: "Welcome" atau "Laravel"
- Biar lebih akurat (nggak cuma cek status code)

**Alert Contacts:**
- Pilih email kamu (default)
- Atau tambah contact lain (Telegram, dll)

### C. Klik "Create Monitor"

---

## Step 3: Setup Notifikasi

### A. Email (Default - Sudah Aktif)

Email notifikasi otomatis ke email yang kamu daftarkan.

### B. Telegram (Recommended)

1. **Buat Bot Telegram:**
   - Chat @BotFather
   - `/newbot`
   - Kasih nama & username
   - Copy Bot Token

2. **Dapatkan Chat ID:**
   - Start chat dengan bot kamu
   - Kirim pesan apapun
   - Buka: `https://api.telegram.org/bot<TOKEN>/getUpdates`
   - Copy Chat ID

3. **Tambah di UptimeRobot:**
   - Dashboard → **"My Settings"**
   - Tab **"Alert Contacts"**
   - **"Add Alert Contact"**
   - Type: **Telegram**
   - Telegram Chat ID: `123456789`
   - Telegram Bot Token: `123456:ABCdef...`
   - **"Create Alert Contact"**

4. **Aktifkan di Monitor:**
   - Edit monitor
   - Centang Telegram contact
   - Save

### C. Discord

1. **Buat Webhook Discord:**
   - Server Settings → Integrations → Webhooks
   - New Webhook
   - Copy Webhook URL

2. **Tambah di UptimeRobot:**
   - My Settings → Alert Contacts
   - Add Alert Contact
   - Type: **Webhook**
   - Webhook URL: `https://discord.com/api/webhooks/...`
   - POST Value:
     ```json
     {"content":"*monitorFriendlyName* is *monitorAlertType*"}
     ```
   - Create

### D. Slack

1. **Buat Incoming Webhook Slack:**
   - Slack workspace → Apps → Incoming Webhooks
   - Add to Slack
   - Choose channel
   - Copy Webhook URL

2. **Tambah di UptimeRobot:**
   - My Settings → Alert Contacts
   - Add Alert Contact
   - Type: **Slack**
   - Slack Webhook URL: paste URL
   - Create

### E. Email O365/Outlook

Bisa tambah email O365 sebagai alert contact:
- My Settings → Alert Contacts
- Add Alert Contact
- Type: **E-mail**
- Email: `email-kamu@domain.com`
- Verifikasi email (cek inbox)

---

## Step 4: Setup Public Status Page (Opsional)

### Buat Status Page Gratis:

1. **Dashboard** → **"Status Pages"**

2. **"Add New Status Page"**

3. **Konfigurasi:**

   **Friendly Name:**
   ```
   Status Website Saya
   ```

   **Type:**
   ```
   Public
   ```

   **Monitors:**
   - Pilih monitor yang mau ditampilkan

   **Custom Domain:** (opsional)
   - Bisa pakai subdomain sendiri
   - Contoh: `status.domain-kamu.com`

   **Design:**
   - Pilih theme
   - Custom logo
   - Custom colors

4. **"Create Status Page"**

5. **Share URL:**
   ```
   https://stats.uptimerobot.com/xxxxx
   ```

---

## Step 5: Monitor Multiple Websites

Bisa tambah sampai **50 monitors** gratis:

**Contoh monitors:**
- Homepage: `https://domain.com`
- Admin Panel: `https://domain.com/admin`
- API: `https://domain.com/api/health`
- Database: Monitor port MySQL (3306)
- Server: Ping IP server

**Cara tambah:**
- Klik "Add New Monitor"
- Ulangi Step 2

---

## Tips & Best Practices

### 1. Monitoring Interval:
- **5 menit** - Free tier (cukup untuk most cases)
- **1 menit** - Paid ($7/bulan) untuk critical apps

### 2. Keyword Monitoring:
Tambahkan keyword check biar lebih akurat:
- Keyword: "Laravel" atau "Welcome"
- Keyword Type: "exists"
- Jadi nggak cuma cek status 200, tapi juga cek content

### 3. Multiple Monitors:
Buat monitor terpisah untuk:
- Homepage
- API endpoints
- Admin panel
- Critical pages

### 4. Alert Threshold:
Default: Alert setelah 1x down
Bisa diubah: Alert setelah 2-3x down (kurangi false positive)

### 5. Maintenance Windows:
Kalau mau maintenance:
- Edit monitor → Pause monitoring
- Atau set "Maintenance Windows" di settings

---

## Perbandingan: UptimeRobot vs Uptime Kuma

| Feature | UptimeRobot | Uptime Kuma |
|---------|-------------|-------------|
| **Harga** | Gratis (50 monitors) | Gratis (unlimited) |
| **Hosting** | Cloud (managed) | Self-hosted |
| **Setup** | 5 menit | 15-30 menit |
| **IP Blocking** | Jarang di-block | Sering di-block |
| **Interval** | 5 menit (free) | Custom (1 detik+) |
| **Notifikasi** | 10+ channels | 20+ channels |
| **Status Page** | Included | Manual setup |
| **Maintenance** | Zero | Perlu maintain server |

**Kesimpulan:**
- **UptimeRobot** - Untuk production, zero maintenance
- **Uptime Kuma** - Untuk self-hosted, full control

---

## Troubleshooting

### Monitor selalu down padahal website UP:

**Cek 1: URL salah**
- Pastikan https:// atau http://
- Pastikan domain benar

**Cek 2: Timeout terlalu kecil**
- Naikkan timeout jadi 60 seconds
- Kalau server lambat

**Cek 3: Keyword nggak ketemu**
- Kalau pakai keyword check
- Pastikan keyword ada di page

**Cek 4: Redirect issue**
- Kalau website redirect
- Enable "Follow redirects"

### Notifikasi nggak masuk:

**Email:**
- Cek spam folder
- Verifikasi email di UptimeRobot

**Telegram:**
- Pastikan bot token & chat ID benar
- Start chat dengan bot dulu

**Discord/Slack:**
- Cek webhook URL valid
- Test webhook manual

---

## Upgrade ke Pro (Opsional)

**Pro Plan: $7/bulan**
- Monitoring interval: 1 menit
- SMS alerts
- Advanced notifications
- Priority support

**Tapi free tier udah cukup** untuk most cases!

---

## Selesai!

Sekarang website kamu dimonitor 24/7 oleh UptimeRobot. Kalau down, langsung dapat notifikasi.

**Next steps:**
1. Setup Telegram notification (paling reliable)
2. Buat public status page
3. Monitor multiple endpoints
4. Share status page ke user/client
