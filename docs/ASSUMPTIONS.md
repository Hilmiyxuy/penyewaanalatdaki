# Dokumentasi Asumsi Pengerjaan Proyek

Dokumen ini mencatat asumsi-asumsi teknis dan fungsional yang diambil selama pengembangan Sistem Informasi Manajemen Penyewaan dan Pengelolaan Inventaris Alat Pendakian Gunung, sesuai ketentuan **PROJECT_SPEC.md** Bagian 1 poin 3.

---

## Asumsi Fase 1 - Fondasi

### 1. Struktur Role & Autentikasi Pengguna
- Kolom `role` pada tabel `users` didefinisikan sebagai `ENUM('admin', 'staff', 'customer')` dengan nilai default `'staff'`.
- Sesuai Bagian 4, pengguna utama sistem operasional konter adalah:
  - **Admin / Pemilik Usaha:** Memiliki akses ke seluruh menu termasuk Laporan Keuangan, Analisis Deskriptif, Manajemen Pengguna, dan Pengaturan Usaha.
  - **Staf Konter:** Mengelola operasional rental harian (melihat inventaris alat, data pelanggan, transaksi sewa, pengembalian, perbaikan alat) tanpa akses ke laporan keuangan dan manajemen pengguna.
- Tersedia akun demo bawaan:
  - Admin: `admin@demo.test` (kata sandi: `password`)
  - Staf: `staf@demo.test` (kata sandi: `password`)

### 2. Sebaran Transaksi Dummy (Seeder)
- Sesuai Bagian 10, disiapkan minimal 60 transaksi dummy (diimplementasikan 62 transaksi) dalam kurun waktu 6 bulan terakhir (rentang Mei 2026 – Oktober 2026).
- Komposisi status transaksi:
  - `dikembalikan`: 48 transaksi (mewakili transaksi selesai dengan riwayat pembayaran lunas, beberapa menyertakan denda keterlambatan dan kerusakan alat ringan/berat/hilang).
  - `dipinjam`: 6 transaksi (transaksi sewa aktif yang sedang berjalan saat ini).
  - `dikonfirmasi`: 4 transaksi (booking mendatang yang telah disetujui dengan DP).
  - `menunggu_konfirmasi`: 2 transaksi (booking baru yang belum diverifikasi).
  - `dibatalkan`: 2 transaksi (booking yang batal).
- Pola kode transaksi mengikuti standar Bagian 6.5: `TRX-YYYYMMDD-XXXX`.

### 3. Skema Data & Tipe Kolom
- Seluruh kolom nominal moneter (`daily_price`, `replacement_value`, `rental_total`, `late_fee`, `damage_fee`, `deposit`, `paid_amount`, `amount`) menggunakan tipe data `DECIMAL(12, 2)` untuk menghindari galat pembulatan floating point.
- Relasi foreign key menggunakan constraint cascade delete pada tabel detail (`rental_items`, `payments`, `rental_status_logs`) untuk integritas data relational MySQL 8+.

### 4. Layout & Antarmuka Pengguna
- Layout menggunakan arsitektur *Sidebar Navigation* di sisi kiri dan *Top Navbar* di bagian atas yang sepenuhnya responsif menggunakan Blade, Tailwind CSS, dan Alpine.js.
- Pada layar mobile/tablet kecil, sidebar tersembunyi dan dapat dibuka melalui tombol hamburger.
- Seluruh teks antarmuka, notifikasi, dan label menggunakan Bahasa Indonesia baku.

### 5. Dasbor Fase 1
- Pada Fase 1, halaman dasbor menampilkan status kesiapan fondasi sistem, ringkasan data hasil migrasi & seeder (total item alat, total kategori, pelanggan, transaksi sewa), serta informasi peran pengguna yang sedang login. Modul visualisasi grafik dan analisis bisnis akan dihubungkan secara penuh pada Fase 4.

---

## Asumsi Fase 2 - Master Data

### 1. Hak Akses Master Data
- **Kategori Alat (`/categories`):** Dibatasi hanya untuk Admin (`role:admin`). Staf yang mengakses langsung dialihkan dengan HTTP 403 Forbidden. Penghapusan kategori dilindungi dari error relasi database: jika kategori masih memuat alat, sistem membatalkan proses dengan pesan peringatan berbahasa Indonesia.
- **Inventaris Alat (`/items`):** Baik Admin maupun Staf dapat menelusuri katalog daftar alat, melakukan pencarian, dan melihat rincian detail alat. Operasi mutasi data (tambah, ubah informasi, hapus) dibatasi khusus Admin. Penghapusan alat dilarang jika alat tersebut sedang terikat transaksi sewa aktif (`dipinjam`, `dikonfirmasi`, atau `menunggu_konfirmasi`).
- **Penyesuaian Stok (`/items/{id}/stock`):** Dibatasi hanya untuk Admin. Setiap perubahan dicatat ke `stock_adjustments` dengan atribut `user_id = Auth::id()`.
- **Manajemen Pelanggan (`/customers`):** Admin dan Staf konter dapat mendaftarkan, mencari, dan memperbarui data pelanggan. Khusus aksi hapus pelanggan dibatasi untuk Admin, dan hanya diizinkan untuk pelanggan yang belum memiliki transaksi sewa untuk melindungi jejak audit transaksi.

### 2. Logika Penyesuaian Stok (Audit Trail)
- Untuk menjaga integritas riwayat inventaris, kuantitas total stok fisik (`total_stock`) tidak dapat diedit secara langsung di form update item. Perubahan stok harus dilakukan melalui menu *Penyesuaian Stok* (`/items/{id}/stock`) dengan memilih salah satu dari 4 tipe:
  1. `tambah`: Pengadaan unit baru (`total_stock` bertambah).
  2. `kurang`: Koreksi stok hilang non-sewa (`total_stock` berkurang, divalidasi agar tidak menyebabkan stok negatif atau memotong unit yang sedang dipinjam penyewa).
  3. `afkir`: Pengeluaran alat rusak berat yang tidak bisa diservis lagi (`total_stock` dan `damaged_stock` berkurang).
  4. `perbaikan_selesai`: Alat rusak yang telah selesai diservis kembali ke status siap pakai (`damaged_stock` berkurang).
- Saat alat baru dibuat dengan `total_stock > 0`, sistem secara otomatis membuat catatan `stock_adjustments` awal sebagai bukti riwayat audit.
- Seluruh mutasi stok dibungkus dalam `DB::transaction` dengan `lockForUpdate()`.

### 3. Media & Penyimpanan Foto Alat
- Foto alat disimpan di direktori publik melalui disk `public` (`storage/app/public/items`).
- Apabila foto tidak diunggah atau belum tersedia, antarmuka menyediakan ikon grafis bertema outdoor secara elegan sebagai *fallback placeholder*.

---

## Asumsi Fase 3 - Transaksi Inti

### 1. Pengecekan Ketersediaan Stok (`AvailabilityService`)
- Sesuai aturan 6.2: `tersedia(X) = total_stock(X) - damaged_stock(X) - SUM(qty) sewa berstatus [dikonfirmasi, dipinjam] yang beririsan dengan [mulai, selesai]`.
- Status `menunggu_konfirmasi` tidak memblokir stok agar tidak terjadi penahanan stok sepihak tanpa DP. Begitu transaksi diverifikasi dan menerima DP (`dikonfirmasi`), stok langsung diblokir pada rentang tanggal tersebut.
- Irisan rentang tanggal diuji dengan formula: `mulai_A <= selesai_B AND selesai_A >= mulai_B`.

### 2. Alur Status & Jejak Audit (`RentalStatusLog`)
- Alur status resmi: `menunggu_konfirmasi -> dikonfirmasi -> dipinjam -> dikembalikan` (atau `dibatalkan`).
- Setiap perubahan status dicatat di tabel `rental_status_logs` mencatat siapa staf yang melakukan perubahan, kapan, dan dari-ke status.
- Transaksi tidak dapat dihapus, melainkan hanya dibatalkan (untuk menjaga integritas audit jejak rekam transaksi).

### 3. Perhitungan Denda Keterlambatan & Kerusakan (`ReturnService`)
- Denda keterlambatan dihitung otomatis jika tanggal pengembalian melewati tanggal selesai sewa (`hari_terlambat * total_tarif_harian * faktor_denda`).
- Denda kerusakan/kehilangan dihitung per barang:
  - Rusak Ringan: 25% nilai penggantian (`replacement_value`)
  - Rusak Berat: 75% nilai penggantian
  - Hilang: 100% nilai penggantian & otomatis mengurangi `total_stock` dan membuat catatan log `stock_adjustments: afkir`
- Barang rusak ringan/berat otomatis menambah `damaged_stock` sehingga keluar dari stok tersedia sampai diselesaikan di modul reparasi.

---

## Asumsi Fase 4 - Laporan & Analisis

### 1. Laporan Keuangan Sederhana (`/reports/finance`)
- Dibatasi khusus Admin (`role:admin`). Staf yang mencoba mengakses dialihkan dengan HTTP 403 Forbidden.
- Menyajikan ringkasan total omzet kotor, sewa murni, denda keterlambatan, denda kerusakan, deposit diterima, dan deposit yang dikembalikan.
- Dilengkapi filter preset periode (Hari Ini, Minggu Ini, Bulan Ini, Tahun Ini, Semua Waktu) dan custom date range.
- Opsi Export Excel (.csv dengan format UTF-8 BOM untuk kompatibilitas penuh Microsoft Excel) dan Export PDF resmi dengan kop toko dan pengesahan tanda tangan pemilik.

### 2. Dasbor Analisis Deskriptif (`/reports/analytics`)
- Dibatasi khusus Admin (`role:admin`).
- Mengimplementasikan 5 Query Analisis Deskriptif dari Bagian 9 PROJECT_SPEC:
  1. Top 10 Alat Terlaris (kuantitas sewa & jumlah transaksi)
  2. Tren Pendapatan 6 Bulan Terakhir (bar chart komparasi sewa pokok vs denda)
  3. Kontribusi Pendapatan per Kategori Alat (doughnut chart)
  4. Frekuensi Kerusakan Alat (deteksi item paling rawan rusak)
  5. Pola Hari Ramai Pengambilan (distribusi hari Senin - Minggu)
- Dilengkapi perhitungan tingkat utilisasi alat (% hari tersewa vs kapasitas unit-hari fisik dalam 60 hari terakhir), pelanggan paling loyal, dan panel *actionable business insight* berbasis aturan.

### 3. Dasbor Utama Sistem (`/dashboard`)
- Bersifat dinamis dan adaptif terhadap peran:
  - Admin melihat ringkasan omzet bulanan, pertumbuhan vs bulan lalu, mini chart tren, dan antrean servis.
  - Staf melihat statistik operasional harian (jadwal serah terima barang hari ini, pengembalian s/d hari ini, antrean verifikasi booking) tanpa rincian angka keuangan penuh.

### 4. Manajemen Pengguna (`/users`) & Pengaturan Usaha (`/settings`)
- CRUD Pengguna sistem khusus Admin untuk mendaftarkan staf konter baru atau administrator tambahan dengan proteksi tidak dapat menghapus akun sendiri yang sedang aktif.
- Pengaturan Usaha menyimpan parameter bisnis dinamis (`late_fee_multiplier`, persentase denda kerusakan, identitas toko) yang disimpan pada tabel `settings`.

---

## Asumsi Fase 5 - Portal Pelanggan & WhatsApp Pengingat

### 1. Portal Pelanggan & Katalog Publik (`/catalog`, `/catalog/availability`)
- Katalog alat (`/catalog`) dapat diakses secara publik baik oleh pengunjung tamu (*guest*) maupun pengguna yang sudah login.
- Fitur cek ketersediaan (`/catalog/availability`) memvalidasi rentang tanggal sewa menggunakan `AvailabilityService` tanpa memerlukan autentikasi login terlebih dahulu, sehingga pendaki dapat mengecek kesiapan alat sebelum registrasi.
- Saat mendaftar akun baru via form registrasi publik, peran pengguna otomatis diatur sebagai `role = 'customer'` dan diarahkan langsung ke riwayat booking pribadi (`/my/bookings`).
- Form booking mandiri pelanggan (`/my/bookings/create`) secara otomatis menyinkronkan profil identitas di tabel `customers` (NIK KTP, nomor WhatsApp, alamat domisili) yang terhubung dengan `user_id`.
- Setiap booking mandiri yang baru dibuat diinisialisasi dengan status `menunggu_konfirmasi`. Pelanggan dapat membatalkan pesanan secara mandiri selama status masih `menunggu_konfirmasi`.

### 2. Notifikasi Pengingat WhatsApp via Link `wa.me`
- Sesuai Bagian 12, integrasi WhatsApp menggunakan skema tautan langsung `https://wa.me/{nomor}?text={url_encoded_text}` tanpa ketergantungan pada vendor/API gateway berbayar pihak ketiga.
- Format nomor telepon Indonesia dinormalisasi otomatis oleh `WhatsAppService` (menghilangkan karakter pemisah, mengubah awalan `08xx` atau `+62` menjadi standar internasional `628xx`).
- Terdapat 4 jenis template pesan otomatis:
  1. *Konfirmasi Booking & Instruksi DP:* rincian kode sewa, jadwal, daftar alat, total tagihan, dan alamat basecamp toko.
  2. *Pengingat Pengambilan (Pickup):* instruksi jadwal ambil dan pengingat membawa kartu identitas asli (KTP/SIM) sebagai jaminan.
  3. *Pengingat Pengembalian (Return):* pengingat batas waktu pengembalian alat agar terhindar dari denda keterlambatan harian.
  4. *Ringkasan Nota / Pelunasan:* rekapitulasi pembayaran selesai dan ucapan terima kasih.
- Akses tombol WhatsApp tersedia baik di detail transaksi staf/admin (`/rentals/{id}`) maupun di panel booking mandiri pelanggan (`/my/bookings/{id}`).

---

## Asumsi Fase 6 - Finalisasi & Dokumentasi

### 1. Pengujian Otomatis (Testing)
- Pengujian menggunakan PHPUnit dengan suite Feature dan Unit test komprehensif yang mencakup seluruh aturan bisnis, validasi ketersediaan stok, transaksi penyewaan multi-item, denda, autentikasi multi-role, katalog publik, dan portal pelanggan.
- Database pengujian menggunakan SQLite in-memory (`:memory:`) untuk kecepatan eksekusi yang optimal tanpa mempengaruhi database MySQL produksi.

### 2. Dokumentasi Teknis
- Dokumentasi ERD resmi disajikan dalam format Mermaid di file `docs/ERD.md` mencakup kamus data untuk 10 tabel basis data, relasi foreign key, tipe data, dan aturan integritas relasional.
- Petunjuk instalasi dan pengoperasian lengkap dicantumkan pada `README.md`.

