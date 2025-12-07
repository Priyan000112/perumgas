# Setup Monitoring & Notifikasi Uptime Kuma

## Step 1: Setup Monitor Website

### Tambah Monitor Baru:
1. Login ke Uptime Kuma kamu
2. Klik **"Add New Monitor"**

### Konfigurasi Monitor:

**Monitor Type:**
```
HTTP(s)
```

**Friendly Name:** (nama monitor, contoh)
```
Website Laravel Saya
```

**URL:**
```
https://domain-website-kamu.com
```

**Heartbeat Interval:** (seberapa sering cek)
```
60 seconds
```
(Artinya cek setiap 1 menit)

**Retries:**
```
3
```
(Coba 3x sebelum dianggap down)

**Heartbeat Retry Interval:**
```
60 seconds
```

**Advanced Options:**

**Accepted Status Codes:**
```
200-299
```
(Semua response 2xx dianggap sukses)

**Ignore TLS/SSL Error:**
- Centang kalau pakai self-signed certificate
- Uncheck kalau pakai SSL valid

**Upside Down Mode:**
- Uncheck (biarkan default)

### Klik "Save"

---

## Step 2: Setup Notifikasi (Telegram - GRATIS & MUDAH)

### A. Buat Bot Telegram:

1. **Buka Telegram**, cari: `@BotFather`

2. **Kirim command:**
   ```
   /newbot
   ```

3. **Kasih nama bot:**
   ```
   Uptime Monitor Bot
   ```

4. **Kasih username bot:** (harus unik, akhiran `bot`)
   ```
   uptimemonitor_namakamubot
   ```

5. **Copy Bot Token** yang dikasih BotFather:
   ```
   123456789:ABCdefGHIjklMNOpqrsTUVwxyz
   ```

### B. Dapatkan Chat ID:

1. **Start chat dengan bot kamu** (klik link dari BotFather)

2. **Kirim pesan apapun** ke bot, contoh: `hello`

3. **Buka browser, akses:**
   ```
   https://api.telegram.org/bot<BOT_TOKEN>/getUpdates
   ```
   Ganti `<BOT_TOKEN>` dengan token kamu

4. **Copy Chat ID** dari response JSON:
   ```json
   "chat":{"id":123456789,"first_name":"Nama Kamu"}
   ```
   Chat ID kamu: `123456789`

### C. Setup di Uptime Kuma:

1. **Klik "Settings"** (icon gear di pojok kanan atas)

2. **Tab "Notifications"**

3. **Klik "Setup Notification"**

4. **Pilih "Telegram"**

5. **Isi form:**

   **Notification Type:**
   ```
   Telegram
   ```

   **Friendly Name:**
   ```
   Telegram Notif
   ```

   **Bot Token:**
   ```
   123456789:ABCdefGHIjklMNOpqrsTUVwxyz
   ```
   (Token dari BotFather)

   **Chat ID:**
   ```
   123456789
   ```
   (Chat ID kamu)

6. **Klik "Test"** - Kamu harus dapat pesan di Telegram

7. **Klik "Save"**

### D. Aktifkan Notifikasi di Monitor:

1. **Kembali ke Dashboard**

2. **Klik monitor yang udah dibuat** (edit)

3. **Scroll ke bawah**, bagian **"Notifications"**

4. **Centang "Telegram Notif"**

5. **Klik "Save"**

---

## Step 3: Setup Notifikasi Email (Alternatif)

### A. Pakai Office 365 / Outlook SMTP:

1. **Setup Notification** → Pilih **"Email (SMTP)"**

2. **Konfigurasi:**

   **Friendly Name:**
   ```
   O365 Email Notif
   ```

   **SMTP Host:**
   ```
   smtp.office365.com
   ```

   **SMTP Port:**
   ```
   587
   ```

   **Security:**
   ```
   TLS
   ```

   **Username:**
   ```
   email-kamu@domain.com
   ```
   (Email O365 kamu lengkap)

   **Password:**
   ```
   Password email O365 kamu
   ```

   **From Email:**
   ```
   email-kamu@domain.com
   ```

   **To Email:**
   ```
   email-tujuan@domain.com
   ```
   (Bisa sama atau beda)

3. **Klik "Test"** - Harus dapat email test

4. **Klik "Save"**

5. **Aktifkan di Monitor** (sama seperti Telegram)

### Catatan O365:

**Kalau gagal kirim email, cek:**

1. **MFA (Multi-Factor Authentication) aktif?**
   - Kalau iya, harus pakai **App Password**
   - Cara buat App Password O365:
     - Login: https://mysignins.microsoft.com/security-info
     - Pilih "Add sign-in method" → "App password"
     - Nama: "Uptime Kuma"
     - Copy password yang di-generate
     - Pakai password ini di Uptime Kuma

2. **SMTP Auth diblokir admin?**
   - Hubungi IT admin untuk enable SMTP AUTH
   - Atau pakai akun personal O365

3. **Pakai akun shared mailbox?**
   - SMTP Host: `smtp.office365.com`
   - Username: `shared-mailbox@domain.com`
   - Password: Password akun yang punya akses ke shared mailbox

### B. Pakai Gmail SMTP:

1. **Setup Notification** → Pilih **"Email (SMTP)"**

2. **Konfigurasi:**

   **Friendly Name:**
   ```
   Gmail Notif
   ```

   **SMTP Host:**
   ```
   smtp.gmail.com
   ```

   **SMTP Port:**
   ```
   587
   ```

   **Security:**
   ```
   TLS
   ```

   **Username:**
   ```
   email-kamu@gmail.com
   ```

   **Password:**
   ```
   App Password (bukan password Gmail biasa!)
   ```

   **From Email:**
   ```
   email-kamu@gmail.com
   ```

   **To Email:**
   ```
   email-tujuan@gmail.com
   ```

3. **Cara buat App Password Gmail:**
   - Buka: https://myaccount.google.com/apppasswords
   - Login Gmail
   - Pilih "Mail" dan "Other"
   - Nama: "Uptime Kuma"
   - Copy password 16 digit yang di-generate

4. **Test & Save**

---

## Step 4: Setup Notifikasi Discord (Alternatif)

### A. Buat Webhook Discord:

1. **Buka Discord Server** kamu

2. **Server Settings** → **Integrations** → **Webhooks**

3. **New Webhook**

4. **Kasih nama:** `Uptime Monitor`

5. **Pilih channel** untuk notifikasi

6. **Copy Webhook URL:**
   ```
   https://discord.com/api/webhooks/123456789/abcdefghijklmnop
   ```

### B. Setup di Uptime Kuma:

1. **Setup Notification** → **"Discord"**

2. **Discord Webhook URL:**
   ```
   https://discord.com/api/webhooks/123456789/abcdefghijklmnop
   ```

3. **Friendly Name:**
   ```
   Discord Notif
   ```

4. **Test & Save**

---

## Step 5: Test Monitoring

### Cara Test:

1. **Matikan website** kamu sementara (atau ganti URL ke yang salah)

2. **Tunggu 1-2 menit**

3. **Cek notifikasi** masuk ke Telegram/Email/Discord

4. **Nyalakan website** lagi

5. **Cek notifikasi "UP"** masuk

---

## Notifikasi Lain yang Tersedia (Gratis):

- **Slack** - Webhook
- **Microsoft Teams** - Webhook
- **Webhook** - Custom webhook ke API kamu
- **Pushy** - Push notification mobile
- **Pushover** - Push notification (paid)
- **Line Notify** - Gratis untuk user Line
- **WhatsApp** (via Twilio - paid)

---

## Tips & Best Practices:

### 1. Heartbeat Interval:
- **60 seconds** - Monitoring normal
- **30 seconds** - Website critical
- **300 seconds (5 menit)** - Hemat resource

### 2. Multiple Monitors:
Buat monitor terpisah untuk:
- Homepage
- API endpoints
- Admin panel
- Database connection

### 3. Status Page (Public):
1. **Settings** → **Status Pages**
2. **Add Status Page**
3. **Pilih monitors** yang mau ditampilkan
4. **Generate public URL**
5. Share ke user/client

### 4. Maintenance Mode:
Kalau mau maintenance, pause monitor dulu:
- Klik monitor → **Pause**
- Selesai maintenance → **Resume**

---

## Troubleshooting:

### Notifikasi tidak masuk:
- Test notifikasi dari Settings
- Cek bot token & chat ID benar
- Pastikan bot sudah di-start
- Cek spam folder (untuk email)

### False positive (website UP tapi dianggap DOWN):
- Naikkan Retries jadi 5
- Naikkan Heartbeat Retry Interval
- Cek Accepted Status Codes

### Monitor tidak jalan:
- Cek URL benar (https/http)
- Cek firewall tidak block Uptime Kuma
- Cek SSL certificate valid

---

## Selesai!

Sekarang kamu akan dapat notifikasi instant kalau website down. Telegram paling recommended karena:
- Gratis
- Real-time
- Bisa di mobile & desktop
- Mudah setup
