# Cara Ganti Gambar Hero Section

## Opsi 1: Pakai Gambar dari Internet (Paling Mudah)

Edit file `resources/views/frontend/home.blade.php`, cari bagian:
```html
<img src="https://illustrations.popsy.co/amber/community.svg">
```

Ganti URL-nya dengan gambar lain, contoh:
```html
<img src="https://undraw.co/illustrations/community.svg">
```

---

## Opsi 2: Upload Gambar Sendiri

### Langkah 1: Buat Folder Images
Di terminal Laragon:
```bash
mkdir public\images
```

### Langkah 2: Copy Gambar
Copy gambar yang mau dipakai ke folder `public/images/`

Contoh:
- `public/images/hero-image.png`
- `public/images/jakarta-culture.jpg`
- `public/images/warga-rtrw.svg`

### Langkah 3: Ganti Kode
Edit `resources/views/frontend/home.blade.php`:

```html
<img src="{{ asset('images/hero-image.png') }}" 
     alt="Komunitas RT/RW" 
     class="hero-image animate-float">
```

Ganti `hero-image.png` dengan nama file gambar kamu!

---

## Pilihan Ilustrasi Gratis

### 1. Undraw (Paling Populer)
- Website: https://undraw.co/illustrations
- Tema: Community, People, Family
- Format: SVG (bisa ganti warna)

Contoh URL:
```
https://undraw.co/illustrations/community.svg
https://undraw.co/illustrations/people.svg
https://undraw.co/illustrations/neighborhood.svg
```

### 2. Popsy Illustrations
- Website: https://illustrations.popsy.co
- Style: Minimalis & Modern
- Format: SVG

Contoh URL:
```
https://illustrations.popsy.co/amber/community.svg
https://illustrations.popsy.co/amber/family.svg
https://illustrations.popsy.co/amber/people.svg
```

### 3. Storyset (Animated)
- Website: https://storyset.com
- Bisa download & customize
- Ada versi animasi!

### 4. Freepik
- Website: https://www.freepik.com
- Banyak pilihan
- Perlu credit (atau premium)

---

## Tips Memilih Gambar

✅ **Ukuran:** Max 500KB biar cepat load
✅ **Format:** SVG (terbaik), PNG, atau JPG
✅ **Resolusi:** Min 800x600px
✅ **Tema:** Sesuai dengan RT/RW (komunitas, warga, rumah)
✅ **Warna:** Matching dengan tema website (pastel/purple)

---

## Troubleshooting

### Gambar Tidak Muncul?
1. Cek nama file sudah benar
2. Cek gambar ada di folder `public/images/`
3. Refresh browser dengan Ctrl+F5
4. Clear cache: `php artisan cache:clear`

### Gambar Terlalu Besar/Kecil?
Edit CSS di `resources/css/app.css`:
```css
.hero-image {
    max-width: 80%; /* Ubah sesuai kebutuhan */
    height: auto;
}
```

### Gambar Tidak Animasi?
Pastikan class `animate-float` ada di tag img:
```html
<img src="..." class="hero-image animate-float">
```

---

## Contoh Lengkap

### Pakai Gambar Jakarta Culture:
1. Save gambar sebagai `jakarta-culture.png`
2. Copy ke `public/images/jakarta-culture.png`
3. Edit `resources/views/frontend/home.blade.php`:

```html
<div class="col-lg-6">
    <div class="hero-illustration">
        <img src="{{ asset('images/jakarta-culture.png') }}" 
             alt="Budaya Jakarta" 
             class="hero-image animate-float">
    </div>
</div>
```

4. Build assets:
```bash
npm run build
```

5. Refresh browser!

---

Selesai! Gambar hero section sudah diganti! 🎨✨
