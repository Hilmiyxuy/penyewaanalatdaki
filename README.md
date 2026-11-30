# Sistem Informasi Manajemen Penyewaan & Pengelolaan Inventaris Alat Pendakian Gunung (Sagara Outdoor)

Aplikasi web berbasis Laravel 11 untuk mendigitalkan pencatatan inventaris alat pendakian, booking rental bebas double-booking, alur status pengambilan dan pengembalian barang, serta pelaporan keuangan & analisis deskriptif.

Proyek ini dibangun mengacu pada spesifikasi dokumen **`PROJECT_SPEC.md`** dengan batasan implementasi saat ini pada **Fase 1 (Fondasi)**.

---

## 🛠️ Tech Stack

- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** Blade Templating, Tailwind CSS, Alpine.js
- **Database:** MySQL 8+ / MariaDB
- **Autentikasi & Scaffolding:** Laravel Breeze (Session-based, multi-role)
- **Zona Waktu & Bahasa:** Asia/Jakarta & Bahasa Indonesia (`id_ID`)

---

## 👥 Akun Demo Bawaan

Sesuai Bagian 10 `PROJECT_SPEC.md`, sistem telah dilengkapi akun demo untuk pengujian:

| Role | Alamat Email | Kata Sandi | Hak Akses |
|---|---|---|---|
| **Admin / Pemilik** | `admin@demo.test` | `password` | Seluruh fitur master data, laporan keuangan, analisis data, manajemen pengguna, dan pengaturan usaha |
| **Staf Konter** | `staf@demo.test` | `password` | Operasional rental harian, data pelanggan, inventaris alat (lihat), pengembalian, dan perbaikan |
| **Pelanggan Demo** | `customer@demo.test` | `password` | Akses portal pelanggan: riwayat booking mandiri, status sewa, dan konfirmasi WhatsApp |

> *Catatan:* Form login juga dilengkapi tombol pintasan *(quick-fill)* sekali klik untuk mengisi kredensial akun demo secara instan.

---

## 🚀 Panduan Instalasi & Menjalankan Aplikasi

### 1. Kebutuhan Sistem
- PHP 8.2 atau 8.3 dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `zip`, `fileinfo`
- MySQL 8.0+ atau MariaDB
- Composer 2.x
- Node.js 18+ dan NPM

### 2. Kloning / Akses Direktori Proyek
Masuk ke direktori proyek:
```bash
cd rental-outdoor
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin file `.env.example` ke `.env` (atau periksa file `.env` yang sudah disiapkan):
```bash
cp .env.example .env
```

Pastikan konfigurasi database di file `.env` sesuai dengan lingkungan MySQL lokal Anda:
```env
APP_NAME="Sagara Outdoor"
APP_ENV=local
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rental_outdoor
DB_USERNAME=root
DB_PASSWORD=
```

Buat database baru di MySQL jika belum ada:
```sql
CREATE DATABASE IF NOT EXISTS rental_outdoor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Generate application key jika belum ada:
```bash
php artisan key:generate
```

### 4. Menjalankan Migrasi & Seeder
Jalankan migrasi seluruh tabel (Bagian 7) beserta seeder data demo lengkap (Bagian 10):
```bash
php artisan migrate:fresh --seed
```

Data yang otomatis diisi oleh seeder:
- **Akun Demo:** Admin & Staf konter
- **Kategori Alat:** 8 kategori (Tenda, Carrier, Sleeping Bag, Matras, Kompor & Nesting, Penerangan, Pakaian, Aksesori)
- **Alat Pendakian:** 18 item alat lengkap dengan kode, harga sewa harian, stok fisik, dan nilai penggantian
- **Pelanggan:** 10 data pelanggan lengkap dengan NIK dan nomor WhatsApp
- **Transaksi Sewa:** 62 transaksi sewa tersebar dalam kurun waktu 6 bulan terakhir beserta detail barang, status log, dan pencatatan pembayaran
- **Pengaturan Usaha:** Parameter denda keterlambatan, persentase denda kerusakan, dan profil toko

### 5. Kompilasi Aset Frontend
Jalankan Vite untuk membangun aset Tailwind CSS dan Alpine.js:
```bash
npm install
npm run build
```

Untuk mode pengembangan aktif:
```bash
npm run dev
```

### 6. Menjalankan Server Aplikasi
Jalankan server pengembangan Laravel:
```bash
php artisan serve
```
Buka browser di alamat: [http://localhost:8000](http://localhost:8000)

---

## 📂 Struktur Database (Bagian 7)

Tabel-tabel yang telah dimigrasikan:
1. `users` - Pengguna sistem dengan peran `role: enum('admin', 'staff', 'customer')`
2. `categories` - Kategori alat pendakian
3. `items` - Master data inventaris alat pendakian & pelacakan stok
4. `stock_adjustments` - Riwayat penyesuaian stok (tambah, kurang, afkir, perbaikan selesai)
5. `customers` - Data identitas dan kontak pendaki penyewa
6. `rentals` - Transaksi booking dan penyewaan alat
7. `rental_items` - Item alat yang disewa dalam setiap transaksi beserta kondisi saat kembali
8. `payments` - Riwayat pembayaran (DP, pelunasan, denda, pengembalian deposit)
9. `rental_status_logs` - Jejak audit perubahan alur status transaksi
10. `settings` - Pengaturan bisnis toko rental dan parameter perhitungan denda

---

## 📌 Status Roadmap Pengerjaan

- **Fase 1 (Fondasi):** [SELESAI] Inisialisasi framework, database migration & seeder, relasi Eloquent, autentikasi multi-role (Admin vs Staf), tata letak antarmuka responsif dark mode, format mata uang & tanggal Indonesia.
- **Fase 2 (Master Data):** [SELESAI]
  - **CRUD Kategori Alat (`/categories`):** Khusus Admin. Daftar kategori dengan hitungan alat, form modal, edit, dan pencegahan hapus bila berelasi dengan alat.
  - **CRUD Inventaris Alat (`/items`):** Admin & Staf dapat melihat katalog. Khusus Admin dapat menambah alat baru dengan upload foto, edit, dan hapus alat. Otomatis menghitung stok ready, sedang dipinjam, dan rusak.
  - **Penyesuaian Stok & Audit Log (`/items/{id}/stock`):** Form penyesuaian (tambah, kurang, afkir, perbaikan selesai) dilengkapi validasi batas stok dan pencatatan audit log otomatis.
  - **CRUD Data Pelanggan (`/customers`):** Pengelolaan identitas pendaki, pencarian NIK/nama/telepon, pintasan chat WhatsApp, dan riwayat sewa per pelanggan.
- **Fase 3 (Transaksi Inti):** [SELESAI]
  - **AvailabilityService:** Logika pengecekan stok per rentang tanggal sesuai Bagian 6.2 untuk mencegah double-booking.
  - **Pemesanan Multi-Item (`/rentals/create`):** Form dinamis dengan kalkulasi estimasi sewa dan ketersediaan stok real-time via AJAX.
  - **Alur Status Transaksi:** Siklus lengkap `menunggu_konfirmasi -> dikonfirmasi -> dipinjam -> dikembalikan` (atau `dibatalkan`) dengan pencatatan jejak audit `rental_status_logs`.
  - **Pembayaran & Nota PDF (`/rentals/{id}/invoice`):** Pencatatan uang muka (DP), pelunasan, serta pencetakan faktur sewa dan nota PDF resmi (DomPDF).
  - **Pemeriksaan Pengembalian & Denda (`/rentals/{id}/return`):** Hitung otomatis denda keterlambatan dan denda kerusakan alat (ringan 25%, berat 75%, hilang 100% & auto-afkir).
  - **Modul Perbaikan Alat (`/repairs`):** Kelola antrean reparasi alat rusak dan mutasi stok kembali ke siap pakai.
- **Fase 4 (Laporan & Analisis):** [SELESAI]
  - **Dasbor Dinamis (`/dashboard`):** Menampilkan metrik live, tren omzet bulanan Chart.js, antrean servis, dan ringkasan transaksi sewa terkini.
  - **Laporan Keuangan (`/reports/finance`):** Rekapitulasi pendapatan sewa, denda keterlambatan, denda kerusakan, dan deposit dengan filter preset & tanggal kustom, serta Export Excel (.csv) dan Export PDF resmi.
  - **Analisis Deskriptif (`/reports/analytics`):** Visualisasi data dengan Chart.js mencakup Top 10 Alat Terlaris, tren omzet bulanan, kontribusi per kategori, pola hari ramai (Senin - Minggu), tingkat utilisasi alat, dan panel *rule-based business insights*.
  - **Manajemen Pengguna (`/users`):** CRUD akun staf dan admin serta penetapan peran (role).
  - **Pengaturan Usaha (`/settings`):** Konfigurasi identitas toko dan parameter perhitungan denda dinamis.
- **Fase 5 (Portal Pelanggan & WhatsApp):** [SELESAI]
  - **Katalog Alat Publik (`/catalog`):** Etalase modern perlengkapan outdoor untuk umum dengan filter kategori, pencarian, dan pengurutan tarif.
  - **Pengecekan Ketersediaan Stok (`/catalog/availability`):** Verifikasi stok siap pakai per rentang tanggal sewa bebas double-booking.
  - **Booking Mandiri Pelanggan (`/my/bookings/create`):** Formulir pemesanan online oleh pelanggan dengan kalkulasi biaya live Alpine.js dan opsi metode pembayaran.
  - **Riwayat Booking Saya (`/my/bookings` & `/my/bookings/{id}`):** Pelacakan alur status sewa, rincian biaya, dan unduh nota resmi.
  - **Integrasi Notifikasi WhatsApp (`wa.me`):** Generator tautan WhatsApp otomatis (`WhatsAppService`) untuk konfirmasi booking, pengingat jadwal pengambilan (H-1/hari H), pengingat batas pengembalian, dan ringkasan nota digital.
- **Fase 6 (Finalisasi & Dokumentasi):** [SELESAI]
  - **Testing Komprehensif:** Suite PHPUnit (Unit & Feature tests) mencakup seluruh skenario aturan bisnis, availability service, transaksi inti, laporan, hingga portal pelanggan dengan status kelulusan 100%.
  - **Dokumentasi ERD (`docs/ERD.md`):** Diagram Mermaid hubungan entitas relasional lengkap dengan kamus data 10 tabel basis data.
  - **Dokumentasi Asumsi Teknis (`docs/ASSUMPTIONS.md`):** Catatan seluruh keputusan arsitektural dan asumsi bisnis proyek.

