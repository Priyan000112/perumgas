# Cara Buat App Password untuk Office 365 / Outlook

## Untuk Akun dengan MFA/2FA Aktif

### Step 1: Buka Security Info

1. **Buka browser**, akses:
   ```
   https://mysignins.microsoft.com/security-info
   ```

2. **Login** dengan akun O365/Outlook kamu

3. **Verifikasi MFA** (pakai Authenticator app atau SMS)

---

### Step 2: Tambah App Password

1. **Klik "Add sign-in method"** atau **"+ Add method"**

2. **Pilih "App password"** dari dropdown

3. **Klik "Add"**

---

### Step 3: Beri Nama App Password

1. **Masukkan nama** untuk app password ini:
   ```
   Uptime Kuma
   ```
   (Atau nama lain yang mudah diingat)

2. **Klik "Next"**

---

### Step 4: Copy Password

1. **Password akan muncul** (format: xxxx-xxxx-xxxx-xxxx)
   
   Contoh:
   ```
   abcd-efgh-ijkl-mnop
   ```

2. **COPY password ini** (klik icon copy atau select & copy manual)

3. **SIMPAN** di tempat aman (notepad, password manager)

4. **PENTING:** Password ini cuma muncul 1x, nggak bisa dilihat lagi!

5. **Klik "Done"**

---

### Step 5: Pakai di Uptime Kuma

1. **Buka Uptime Kuma** → Settings → Notifications

2. **Setup Notification** → Email (SMTP)

3. **Isi form:**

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
   email-kamu@outlook.com
   ```
   (atau @domain.com untuk O365 corporate)

   **Password:**
   ```
   abcd-efgh-ijkl-mnop
   ```
   (Paste app password yang tadi di-copy)

   **From Email:**
   ```
   email-kamu@outlook.com
   ```

   **To Email:**
   ```
   email-tujuan@outlook.com
   ```

4. **Klik "Test"** - Harus dapat email test

5. **Klik "Save"**

---

## Troubleshooting

### Tidak ada opsi "App password"?

**Kemungkinan 1: MFA belum aktif**
- App password cuma tersedia kalau MFA aktif
- Aktifkan MFA dulu:
  1. Buka https://mysignins.microsoft.com/security-info
  2. Add method → Authenticator app atau Phone
  3. Setup MFA
  4. Setelah itu baru bisa bikin App password

**Kemungkinan 2: Admin menonaktifkan fitur ini**
- Untuk akun corporate O365, admin bisa disable App password
- Hubungi IT admin untuk enable
- Atau minta admin enable SMTP AUTH untuk akun kamu

**Kemungkinan 3: Pakai akun personal Outlook.com**
- Outlook.com personal kadang nggak support App password
- Solusi: Pakai password biasa (kalau MFA nggak aktif)
- Atau aktifkan "Less secure app access" (deprecated)

---

### Error "Authentication failed" saat test email?

**Cek 1: Password salah**
- Pastikan copy app password dengan benar
- Termasuk tanda "-" (dash) atau tanpa dash (coba keduanya)
- Format bisa: `abcd-efgh-ijkl-mnop` atau `abcdefghijklmnop`

**Cek 2: SMTP Auth diblokir**
- Admin O365 bisa block SMTP AUTH
- Cek dengan IT admin
- Atau coba pakai akun lain untuk test

**Cek 3: Username salah**
- Harus email lengkap: `nama@outlook.com` atau `nama@domain.com`
- Jangan cuma username: `nama` ❌

**Cek 4: Port & Security salah**
- Port: 587 (TLS) ✅
- Port: 465 (SSL) - kadang work, tapi nggak recommended
- Port: 25 (Plain) - biasanya diblokir

---

### Cara hapus App Password lama:

1. Buka https://mysignins.microsoft.com/security-info

2. Cari **"App passwords"** di list

3. Klik **"Delete"** pada app password yang mau dihapus

4. Confirm delete

5. Bikin app password baru kalau perlu

---

## Alternative: Pakai OAuth2 (Advanced)

Kalau SMTP Auth nggak work, bisa pakai OAuth2:

**Tapi Uptime Kuma belum support OAuth2 untuk email.**

Solusi:
1. Pakai notifikasi lain (Telegram, Discord, Slack)
2. Atau setup email relay/forwarder
3. Atau pakai Gmail sebagai alternatif

---

## Tips Keamanan:

1. **Jangan share** app password ke orang lain
2. **Buat app password terpisah** untuk setiap aplikasi
3. **Hapus app password** yang nggak dipakai lagi
4. **Ganti app password** secara berkala (3-6 bulan)
5. **Simpan di password manager** (1Password, Bitwarden, dll)

---

## Selesai!

Sekarang kamu bisa pakai email O365/Outlook untuk notifikasi Uptime Kuma dengan aman.
