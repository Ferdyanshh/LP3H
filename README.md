# LP3H — Sistem Pelatihan & Pendampingan Pendamping Proses Produk Halal (P3H)

Aplikasi web berbasis **Laravel 13** untuk pengelolaan pelatihan calon Pendamping Proses Produk Halal (P3H), meliputi pembelajaran modul, pre-test & post-test, uji praktik & simulasi NIB/SiHalal, penilaian & evaluasi peserta, hingga manajemen keuangan tagihan BPJPH.

## Fitur Utama

- **Portal Publik & Autentikasi**
  - Halaman profil, informasi layanan, dan kontak.
  - Registrasi, login, verifikasi email, dan reset password berbasis OTP dengan rate limiting.
  - Kontrol akses berbasis peran (`peserta`, `admin_pelatihan`, `admin_keuangan`, `super_admin`).
- **Area Peserta (`peserta`)**
  - Pembelajaran **Modul 1–3**, **Pre-Test**, dan **Post-Test**.
  - **Uji Praktik**: katalog bahan, daftar KBLI, panduan & input tugas (dengan enkripsi lampiran/data sensitif).
  - **Simulasi Interaktif**: simulasi pendaftaran & pengajuan **NIB (OSS)** serta **SiHalal (Self-Declare)**.
- **Area Admin Pelatihan (`admin_pelatihan` / `super_admin`)**
  - Manajemen jadwal pelatihan.
  - Penilaian tugas uji praktik peserta.
  - Evaluasi hasil tes & pemberian kesempatan percobaan tambahan.
- **Area Admin Keuangan (`admin_keuangan` / `super_admin`)**
  - Manajemen tagihan BPJPH, status pembayaran & fee, import/export data, serta rekonsiliasi massal.
- **Manajemen Pengguna (`super_admin`)**
  - Pengelolaan akun pengguna, peran, dan reset password.

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel `^13.17`
- **Frontend**: Blade, Tailwind CSS `^4.0`, Vite `^8.0`
- **Database**: MySQL `8.4` (Docker) / SQLite atau MySQL (Lokal)
- **Containerization**: Docker & Docker Compose (PHP-FPM + Nginx + MySQL)
- **Testing**: PHPUnit `^12.5` (Feature/Unit) & Playwright `^1.66` (E2E)

---

## Persyaratan

### Setup Lokal
- PHP >= 8.3 & Composer
- Node.js & npm
- Database (SQLite / MySQL)

### Setup Docker
- Docker & Docker Compose

---

## Cara Menjalankan

### 1. Setup Lokal

```bash
# 1. Clone repository
git clone <url-repository-anda>
cd LP3H

# 2. Jalankan script setup Composer (install dependencies, buat .env, generate key, migrate, npm install & build)
composer setup

# 3. Jalankan server pengembangan (Laravel + Vite)
composer dev
```

Atau jalankan secara manual jika ingin mengatur database terlebih dahulu:

```bash
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan konfigurasi DB_* di .env
php artisan migrate
npm install
npm run build
php artisan serve
```

### 2. Setup Docker

```bash
# 1. Salin file environment Docker
cp .env.docker.example .env.docker
```

Sesuaikan nilai di `.env.docker` (terutama `APP_KEY`, `DB_PASSWORD`, dan `DB_ROOT_PASSWORD`). Anda bisa generate `APP_KEY` dengan `php artisan key:generate --show` jika PHP terpasang, atau setelah container berjalan.

```bash
# 2. Build dan jalankan container (app, nginx, db)
docker compose up -d --build

# 3. Jalankan migrasi database di dalam container app
docker compose exec app php artisan migrate --force
```

Aplikasi akan tersedia di `http://localhost:8080` (atau sesuai `APP_PORT` di `.env.docker`).

---

## Menjalankan Pengujian (Testing)

### PHPUnit (Feature & Unit Tests)

```bash
composer test
# atau
php artisan test
```

### Playwright (End-to-End Tests)

```bash
# Jalankan seluruh E2E test
npm run test:e2e

# Jalankan dengan UI mode interaktif
npm run test:e2e:ui
```

Konfigurasi E2E berada di `playwright.config.js` dan menjalankan server uji melalui `tests/e2e/start-server.mjs`.

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
