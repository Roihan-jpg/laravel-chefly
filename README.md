# Chefly 🍳
**Pre-Test Internship — PT. Fahove Teknologi Indonesia**
Role: Junior Developer

Aplikasi web resep makanan berbasis Laravel + MySQL.

---

## Tech Stack
- PHP 8.3
- Laravel 11
- MySQL
- Tailwind CSS (CDN)
- Alpine.js (CDN)
- Laravel Breeze (Auth scaffolding)

---

## Fitur
- Welcome Screen & Branding
- Register & Login dengan validasi
- Verifikasi OTP via email (log driver)
- Forgot Password dengan OTP reset
- Onboarding pilih Cuisine & Food Category
- Halaman Utama Resep dengan tab filter
- Detail Resep (Ingredients, Directions, Reviews)
- Rating & Review resep
- Search resep real-time
- Watchlist (simpan, cari, hapus dengan konfirmasi)
- Profile & ganti password

---

## Cara Instalasi

### 1. Clone / Extract Project
```bash
cd C:\laragon\www
# ekstrak zip ke folder chefly
```
---

### 2. Install Dependencies
```bash
cd chefly
composer install
npm install && npm run build
```

---

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`:
APP_NAME=Chefly
DB_DATABASE=chefly_db
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log

---

### 4. Setup Database

Buat database `chefly_db` di MySQL, lalu:
```bash
php artisan migrate
php artisan db:seed
```

Atau import langsung dari SQL dump:
```bash
mysql -u root chefly_db < chefly_db.sql
```

### 5. Jalankan Server
```bash
php artisan serve
```

Buka: **http://localhost:8000**

---

## Cara Melihat OTP (Development)

Karena email driver menggunakan `log`, OTP tidak dikirim via email sungguhan.
Buka file berikut untuk melihat kode OTP:
storage/logs/laravel.log

Cari baris seperti:
OTP [verify] for nama@email.com: 123456
---

## Akun Demo (setelah seed)

Tidak ada akun demo bawaan — silakan register akun baru melalui aplikasi.

---

## Struktur Folder Penting

| Path                     | Deskripsi                    |
|--------------------------|------------------------------|
| app/Http/Controllers/    | Logic tiap fitur             |
| app/Models/              | Model database               |
| resources/views/         | Tampilan (Blade templates)   |
| database/migrations/     | Struktur tabel               |
| database/seeders/        | Data awal                    |
| routes/web.php           | Semua URL route              |