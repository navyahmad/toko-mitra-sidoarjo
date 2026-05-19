<p align="center">
  <img src="public/storage/default/logo.jpg" width="100" alt="SidoAgri / Toko Mitra Sidoarjo">
</p>

<h1 align="center">Toko Mitra Sidoarjo - Platform E-Commerce & Rekomendasi Pintar (SPK)</h1>

<p align="center">
  Platform E-Commerce Modern berbasis <strong>Laravel</strong> yang ditujukan untuk mendigitalkan UMKM oleh-oleh khas Sidoarjo. Dilengkapi dengan Integrasi Payment Gateway (Midtrans), Sistem Pendukung Keputusan (AHP & SAW), dan Chatbot AI Cerdas. Proyek ini disusun untuk kompetisi <strong>OLIVIA 2026</strong>.
</p>

---

## 🌟 Fitur Utama

- **Sistem Pendukung Keputusan (SPK):** Algoritma hibrida **AHP (Analytical Hierarchy Process)** dan **SAW (Simple Additive Weighting)** untuk merekomendasikan produk terbaik kepada pembeli berdasarkan preferensi (rasa, porsi, tingkat gula/garam). Admin juga bisa menggunakan fitur ini untuk kalkulasi target prioritas produksi bulanan.
- **Role-Based Access Control (RBAC):** Memiliki 3 *role* pengguna utama: **Admin/Owner** (manajemen produk & pesanan), **Pembeli** (berbelanja & transaksi), dan **Driver/Kurir** (manajemen status pengiriman).
- **Payment Gateway Midtrans:** Proses pembayaran (*checkout*) secara terintegrasi, real-time, dan mendukung metode *cashless* otomatis (bisa dicoba melalui Midtrans Sandbox).
- **Pencegahan N+1 Problem:** Kode *backend* teroptimisasi tingkat tinggi. Memanfaatkan *Eager Loading* di seluruh sistem untuk mencegah *query* database yang berlebihan.
- **Desain Premium & Human-Centric:** Menggunakan *Tailwind CSS* untuk menghasilkan *User Interface* (UI) yang estetik, *responsive*, dengan efek transisi kaca (*glassmorphism*) yang kekinian.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 11, PHP 8+
- **Frontend:** HTML5, Blade Templating, Tailwind CSS, FontAwesome 6
- **Database:** MySQL
- **Integrasi Pihak Ketiga:** Midtrans Payment API, Iconify, AOS (Animate On Scroll)

---

## 🚀 Panduan Instalasi (Lokal)

Jika Anda ingin menjalankan proyek ini secara lokal, ikuti langkah-langkah berikut:

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/USERNAME/oleh-oleh-sidoarjo.git
   cd oleh-oleh-sidoarjo
   ```
2. **Install semua dependensi PHP:**
   ```bash
   composer install
   ```
3. **Salin file environment & konfigurasi database:**
   Salin `.env.example` ke `.env`, kemudian buka file `.env` dan atur koneksi database Anda (misal `DB_DATABASE=oleh_oleh_sidoarjo`).
4. **Generate App Key & Storage Link:**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```
5. **Migrasi dan jalankan Seeder (SANGAT PENTING):**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Perintah ini akan otomatis membuat tabel dan mengisi data awal (produk, kategori, dan akun pengguna/admin).*
6. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
7. Buka browser dan navigasikan ke `http://127.0.0.1:8000`.

---

## 🔐 Kredensial Login (Akun Demo)

Proyek ini telah dilengkapi dengan akun bawaan (seeder) agar Anda dapat langsung menguji coba berbagai hak akses:

### 1. Akun Admin (Owner)
- **Email:** `owner@sidoarjoheritage.com`
- **Password:** `password123`

### 2. Akun Pembeli (Customer)
- **Email:** `budi@gmail.com`
- **Password:** `password123`

### 3. Akun Driver (Kurir)
- **Email:** `driver@sidoarjoheritage.com`
- **Password:** `password123`

---

## 📄 Lisensi
Hak Cipta &copy; 2026. Proyek ini merupakan hak kekayaan intelektual tim untuk perlombaan OLIVIA 2026.

---
<p align="center">
  <i>Dibuat dengan ❤️ untuk kemajuan UMKM Sidoarjo.</i>
</p>
