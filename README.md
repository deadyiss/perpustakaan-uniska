# Perpustakaan UNISKA — Setup Guide

## Prerequisites
- PHP 8.2+ (kamu punya 8.5.6 via Scoop — OK)
- Composer 2.x
- Node.js LTS + npm
- MySQL (via Laragon, pastikan sudah running)
- Laravel Installer 5.x

---

## 1. Generate Laravel Project

```bash
laravel new perpustakaan-uniska
```

Pilihan saat wizard muncul:
- Starter kit: **Breeze**
- Breeze stack: **Blade with Alpine**
- Dark mode: **No**
- Testing: **Pest** (atau PHPUnit, bebas)
- Database: **MySQL**

```bash
cd perpustakaan-uniska
```

---

## 2. Copy File dari Paket Ini

Salin semua file dari folder ini ke dalam project Laravel yang baru dibuat.
File yang disalin akan **menimpa** file yang di-generate Breeze — itu disengaja.

```
database/migrations/         → timpa semua file migration
database/seeders/            → timpa DatabaseSeeder.php
app/Models/                  → timpa User.php, tambah Anggota.php & Buku.php
app/Http/Middleware/         → tambah CheckRole.php
app/Http/Controllers/        → tambah semua controller
app/Http/Controllers/Auth/   → timpa AuthenticatedSessionController.php
app/Http/Requests/Auth/      → timpa LoginRequest.php
bootstrap/app.php            → timpa (tambahan middleware alias)
routes/web.php               → timpa
resources/views/             → timpa semua view
.env.example                 → referensi, jangan langsung timpa .env kamu
railway.toml                 → tambah di root project
```

---

## 3. Konfigurasi .env

Buka file `.env` di root project, sesuaikan bagian database:

```env
APP_NAME="Perpustakaan UNISKA"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpusuniska
DB_USERNAME=root
DB_PASSWORD=
```

---

## 4. Buat Database

Buka phpMyAdmin atau terminal MySQL, jalankan:

```sql
CREATE DATABASE db_perpusuniska;
```

---

## 5. Install Dependencies & Build Assets

```bash
composer install
npm install
npm run build
```

---

## 6. Generate App Key + Migrate + Seed

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
```

Seeder akan membuat akun default:
- **username:** `admin` | **password:** `admin123` | **level:** Admin
- **username:** `petugas` | **password:** `petugas123` | **level:** Petugas

---

## 7. Jalankan Lokal

```bash
php artisan serve
```

Buka `http://localhost:8000`

---

## 8. Deploy ke Railway

### 8.1 Push ke GitHub dulu

```bash
git init
git add .
git commit -m "feat: initial commit perpustakaan uniska"
git remote add origin https://github.com/deadyiss/perpustakaan-uniska.git
git push -u origin main
```

### 8.2 Setup Railway

1. Buka [railway.app](https://railway.app) → New Project → Deploy from GitHub Repo
2. Pilih repository `perpustakaan-uniska`
3. Tambah plugin **MySQL** dari Railway dashboard
4. Di tab **Variables** project Laravel, set environment variables:

```
APP_NAME=Perpustakaan UNISKA
APP_ENV=production
APP_KEY=          ← generate: php artisan key:generate --show
APP_DEBUG=false
APP_URL=https://[nama-domain-railway-kamu].up.railway.app

DB_CONNECTION=mysql
DB_HOST=          ← dari Railway MySQL plugin: MYSQLHOST
DB_PORT=          ← MYSQLPORT
DB_DATABASE=      ← MYSQLDATABASE
DB_USERNAME=      ← MYSQLUSER
DB_PASSWORD=      ← MYSQLPASSWORD
```

5. Railway akan auto-detect `railway.toml` dan menjalankan build + migrate otomatis.

### 8.3 Jalankan Migrate di Production

Setelah deploy pertama berhasil, buka Railway → project → tab **Deploy** → **Run Command**:

```bash
php artisan migrate --force
php artisan db:seed --force
```

---

## Struktur Tabel

| Tabel | Relasi |
|---|---|
| `tb_user` | Standalone (login) |
| `tb_anggota` | HasMany tb_buku |
| `tb_buku` | BelongsTo tb_anggota (nullable FK) |

## Role & Akses

| Route | Admin | Petugas |
|---|---|---|
| /users/* | ✓ | ✗ (403) |
| /anggota/* | ✓ | ✓ |
| /buku/* | ✓ | ✓ |
| /laporan/* | ✓ | ✓ |
