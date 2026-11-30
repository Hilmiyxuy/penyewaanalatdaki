# Entity Relationship Diagram (ERD) & Kamus Data
## Sistem Informasi Manajemen Penyewaan & Pengelolaan Inventaris Alat Pendakian Gunung (Sagara Outdoor)

Dokumen ini memuat arsitektur basis data relasional sistem penyewaan dan inventaris alat pendakian gunung berbasis web, mengacu pada **PROJECT_SPEC.md** Bagian 7 dan Bagian 11.

---

## 1. Visualisasi Diagram Hubungan Antar Entitas (Mermaid ERD)

```mermaid
erDiagram
    USERS ||--o| CUSTOMERS : "memiliki profil (1:0..1)"
    USERS ||--o{ RENTALS : "membuat transaksi (1:N)"
    USERS ||--o{ STOCK_ADJUSTMENTS : "mencatat mutasi (1:N)"
    USERS ||--o{ RENTAL_STATUS_LOGS : "mengubah status (1:N)"

    CATEGORIES ||--|{ ITEMS : "mengelompokkan (1:N)"
    ITEMS ||--o{ STOCK_ADJUSTMENTS : "riwayat penyesuaian (1:N)"
    ITEMS ||--o{ RENTAL_ITEMS : "dipesan dalam (1:N)"

    CUSTOMERS ||--o{ RENTALS : "menyewa alat (1:N)"

    RENTALS ||--|{ RENTAL_ITEMS : "memuat item (1:N)"
    RENTALS ||--o{ PAYMENTS : "memiliki riwayat bayar (1:N)"
    RENTALS ||--|{ RENTAL_STATUS_LOGS : "memiliki jejak audit (1:N)"

    SETTINGS {
        bigint id PK
        string key "unique"
        text value
        datetime created_at
        datetime updated_at
    }

    USERS {
        bigint id PK
        string name
        string email "unique"
        string password
        enum role "admin, staff, customer"
        datetime email_verified_at
        datetime created_at
        datetime updated_at
    }

    CATEGORIES {
        bigint id PK
        string name "unique"
        text description "nullable"
        datetime created_at
        datetime updated_at
    }

    ITEMS {
        bigint id PK
        bigint category_id FK
        string code "unique"
        string name
        text description "nullable"
        string photo "nullable"
        decimal daily_price "12,2"
        int total_stock
        int damaged_stock "default 0"
        decimal replacement_value "12,2"
        boolean is_active "default true"
        datetime created_at
        datetime updated_at
    }

    STOCK_ADJUSTMENTS {
        bigint id PK
        bigint item_id FK
        bigint user_id FK
        enum type "tambah, kurang, afkir, perbaikan_selesai"
        int quantity
        text note "nullable"
        datetime created_at
        datetime updated_at
    }

    CUSTOMERS {
        bigint id PK
        bigint user_id FK "nullable"
        string name
        string identity_number
        string phone
        text address "nullable"
        text notes "nullable"
        datetime created_at
        datetime updated_at
    }

    RENTALS {
        bigint id PK
        string code "unique"
        bigint customer_id FK
        bigint created_by FK
        date start_date
        date end_date
        datetime returned_at "nullable"
        enum status "menunggu_konfirmasi, dikonfirmasi, dipinjam, dikembalikan, dibatalkan"
        decimal rental_total "12,2"
        decimal late_fee "12,2"
        decimal damage_fee "12,2"
        decimal deposit "12,2"
        decimal paid_amount "12,2"
        enum payment_method "tunai, transfer"
        text notes "nullable"
        datetime created_at
        datetime updated_at
    }

    RENTAL_ITEMS {
        bigint id PK
        bigint rental_id FK
        bigint item_id FK
        int quantity
        decimal daily_price "12,2"
        decimal subtotal "12,2"
        enum return_condition "baik, rusak_ringan, rusak_berat, hilang nullable"
        int returned_quantity "default 0"
        decimal damage_fee "12,2"
        datetime created_at
        datetime updated_at
    }

    PAYMENTS {
        bigint id PK
        bigint rental_id FK
        decimal amount "12,2"
        enum type "dp, pelunasan, denda, pengembalian_deposit"
        enum method "tunai, transfer"
        datetime paid_at
        datetime created_at
        datetime updated_at
    }

    RENTAL_STATUS_LOGS {
        bigint id PK
        bigint rental_id FK
        bigint user_id FK
        string from_status "nullable"
        string to_status
        datetime created_at
        datetime updated_at
    }
```

---

## 2. Kamus Data (Data Dictionary)

### 2.1 Tabel `users`
Menyimpan identitas kredensial seluruh pengguna sistem (Pemilik, Staf Konter, dan Pelanggan).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key (Auto Increment) |
| `name` | VARCHAR(255) | Tidak | Nama lengkap pengguna |
| `email` | VARCHAR(255) | Tidak | Alamat surel unik untuk autentikasi login |
| `email_verified_at` | TIMESTAMP | Ya | Waktu verifikasi email |
| `password` | VARCHAR(255) | Tidak | Kata sandi terenkripsi (Bcrypt) |
| `role` | ENUM('admin','staff','customer') | Tidak | Hak akses peran: admin, staff, atau customer (default: staff) |
| `remember_token` | VARCHAR(100) | Ya | Token "Remember Me" sesi login |
| `created_at` | TIMESTAMP | Ya | Waktu pencatatan data |
| `updated_at` | TIMESTAMP | Ya | Waktu modifikasi terakhir |

---

### 2.2 Tabel `categories`
Menyimpan kategori klasifikasi peralatan luar ruangan (outdoor gear).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `name` | VARCHAR(255) | Tidak | Nama kategori (Tenda, Carrier, Sleeping Bag, Kompor, dll) - Unique |
| `description` | TEXT | Ya | Uraian penjelasan kategori |
| `created_at` | TIMESTAMP | Ya | Waktu pembuatan |
| `updated_at` | TIMESTAMP | Ya | Waktu perubahan |

---

### 2.3 Tabel `items`
Menyimpan master data inventaris fisik alat pendakian dan pencatatan kuantitas stok.

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `category_id` | BIGINT UNSIGNED | Tidak | Foreign Key merujuk ke `categories.id` (RESTRICT on delete) |
| `code` | VARCHAR(50) | Tidak | Kode unik inventaris (contoh: `TND-001`, `CRR-001`) - Unique |
| `name` | VARCHAR(255) | Tidak | Nama alat pendakian gunung |
| `description` | TEXT | Ya | Spesifikasi teknis, dimensi, atau kapasitas alat |
| `photo` | VARCHAR(255) | Ya | Path file foto fisik alat di storage |
| `daily_price` | DECIMAL(12, 2) | Tidak | Tarif biaya sewa per hari (Rupiah) |
| `total_stock` | INT | Tidak | Total unit fisik yang dimiliki toko |
| `damaged_stock` | INT | Tidak | Unit yang sedang rusak / antrean servis (default: 0) |
| `replacement_value` | DECIMAL(12, 2) | Tidak | Nilai penggantian barang sebagai acuan persentase denda |
| `is_active` | BOOLEAN | Tidak | Status keaktifan alat untuk disewakan (default: true) |
| `created_at` | TIMESTAMP | Ya | Waktu pencatatan |
| `updated_at` | TIMESTAMP | Ya | Waktu perubahan |

---

### 2.4 Tabel `stock_adjustments`
Mencatat seluruh mutasi kuantitas stok fisik alat sebagai jejak audit inventaris (Bagian 5.2).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `item_id` | BIGINT UNSIGNED | Tidak | Foreign Key merujuk ke `items.id` (CASCADE on delete) |
| `user_id` | BIGINT UNSIGNED | Tidak | Foreign Key staf/admin pencatat ke `users.id` |
| `type` | ENUM | Tidak | Tipe penyesuaian: `tambah`, `kurang`, `afkir`, `perbaikan_selesai` |
| `quantity` | INT | Tidak | Jumlah unit yang dimutasi |
| `note` | TEXT | Ya | Keterangan alasan penyesuaian stok |
| `created_at` | TIMESTAMP | Ya | Waktu eksekusi mutasi |
| `updated_at` | TIMESTAMP | Ya | Waktu pembaruan |

---

### 2.5 Tabel `customers`
Menyimpan identitas pelanggan penyewa alat pendakian gunung (Bagian 5.3).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `user_id` | BIGINT UNSIGNED | Ya | Foreign Key opsional ke `users.id` jika memiliki akun portal |
| `name` | VARCHAR(255) | Tidak | Nama lengkap pelanggan |
| `identity_number` | VARCHAR(50) | Tidak | Nomor KTP / SIM / identitas resmi |
| `phone` | VARCHAR(25) | Tidak | Nomor telepon / WhatsApp aktif |
| `address` | TEXT | Ya | Alamat domisili pelanggan |
| `notes` | TEXT | Ya | Catatan riwayat atau reputasi pelanggan |
| `created_at` | TIMESTAMP | Ya | Waktu registrasi |
| `updated_at` | TIMESTAMP | Ya | Waktu update |

---

### 2.6 Tabel `rentals`
Menyimpan master transaksi booking dan penyewaan alat (Bagian 5.4 & 6.1).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `code` | VARCHAR(50) | Tidak | Kode unik transaksi format `TRX-YYYYMMDD-XXXX` - Unique |
| `customer_id` | BIGINT UNSIGNED | Tidak | Foreign Key penyewa ke `customers.id` |
| `created_by` | BIGINT UNSIGNED | Tidak | Foreign Key staf pembuat ke `users.id` |
| `start_date` | DATE | Tidak | Tanggal awal mulai masa sewa |
| `end_date` | DATE | Tidak | Tanggal akhir rencana masa sewa |
| `returned_at` | DATETIME | Ya | Waktu aktual barang dikembalikan |
| `status` | ENUM | Tidak | Status sewa: `menunggu_konfirmasi`, `dikonfirmasi`, `dipinjam`, `dikembalikan`, `dibatalkan` |
| `rental_total` | DECIMAL(12, 2) | Tidak | Total biaya sewa pokok |
| `late_fee` | DECIMAL(12, 2) | Tidak | Denda keterlambatan (default: 0) |
| `damage_fee` | DECIMAL(12, 2) | Tidak | Denda kerusakan / kehilangan (default: 0) |
| `deposit` | DECIMAL(12, 2) | Tidak | Uang deposit / jaminan (default: 0) |
| `paid_amount` | DECIMAL(12, 2) | Tidak | Akumulasi dana yang telah disetorkan |
| `payment_method` | ENUM('tunai','transfer') | Tidak | Metode pembayaran sewa |
| `notes` | TEXT | Ya | Catatan khusus sewa |
| `created_at` | TIMESTAMP | Ya | Waktu pembuatan booking |
| `updated_at` | TIMESTAMP | Ya | Waktu pembaruan status |

---

### 2.7 Tabel `rental_items`
Menyimpan rincian item alat yang disewa dalam setiap transaksi (snapshot harga harian).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `rental_id` | BIGINT UNSIGNED | Tidak | Foreign Key ke `rentals.id` (CASCADE on delete) |
| `item_id` | BIGINT UNSIGNED | Tidak | Foreign Key ke `items.id` |
| `quantity` | INT | Tidak | Jumlah unit alat yang disewa |
| `daily_price` | DECIMAL(12, 2) | Tidak | Snapshot tarif sewa per hari saat transaksi dibuat |
| `subtotal` | DECIMAL(12, 2) | Tidak | Hasil kali `daily_price * quantity * lama_hari` |
| `return_condition` | ENUM | Ya | Kondisi barang saat kembali: `baik`, `rusak_ringan`, `rusak_berat`, `hilang` |
| `returned_quantity` | INT | Tidak | Kuantitas alat yang telah kembali (default: 0) |
| `damage_fee` | DECIMAL(12, 2) | Tidak | Denda kerusakan yang dikenakan pada item ini (default: 0) |
| `created_at` | TIMESTAMP | Ya | Waktu pencatatan |
| `updated_at` | TIMESTAMP | Ya | Waktu pembaruan pengembalian |

---

### 2.8 Tabel `payments`
Menyimpan riwayat arus kas pembayaran (DP, Pelunasan, Denda, Pengembalian Deposit).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `rental_id` | BIGINT UNSIGNED | Tidak | Foreign Key ke `rentals.id` (CASCADE on delete) |
| `amount` | DECIMAL(12, 2) | Tidak | Nominal pembayaran (Rupiah) |
| `type` | ENUM | Tidak | Jenis: `dp`, `pelunasan`, `denda`, `pengembalian_deposit` |
| `method` | ENUM('tunai','transfer') | Tidak | Kanal bayar: tunai atau transfer bank |
| `paid_at` | DATETIME | Tidak | Waktu transaksi pembayaran |
| `created_at` | TIMESTAMP | Ya | Waktu input sistem |
| `updated_at` | TIMESTAMP | Ya | Waktu perubahan |

---

### 2.9 Tabel `rental_status_logs`
Menyimpan jejak audit (*audit trail*) setiap perubahan alur status transaksi sewa (Bagian 6.5).

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `rental_id` | BIGINT UNSIGNED | Tidak | Foreign Key ke `rentals.id` (CASCADE on delete) |
| `user_id` | BIGINT UNSIGNED | Tidak | Foreign Key staf pengubah ke `users.id` |
| `from_status` | VARCHAR(50) | Ya | Status awal sebelum perubahan (null saat baru dibuat) |
| `to_status` | VARCHAR(50) | Tidak | Status baru tujuan |
| `created_at` | TIMESTAMP | Ya | Waktu pencatatan audit |
| `updated_at` | TIMESTAMP | Ya | Waktu update |

---

### 2.10 Tabel `settings`
Menyimpan pasangan kunci-nilai (*key-value*) konfigurasi usaha mitra toko outdoor.

| Nama Kolom | Tipe Data | Nullable | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | Tidak | Primary Key |
| `key` | VARCHAR(255) | Tidak | Kunci pengaturan unik (`late_fee_multiplier`, `lost_percent`, dll) |
| `value` | TEXT | Ya | Nilai parameter bisnis toko |
| `created_at` | TIMESTAMP | Ya | Waktu inisialisasi |
| `updated_at` | TIMESTAMP | Ya | Waktu perubahan |

---

## 3. Aturan Integritas Relasional
1. **Pencegahan Double-Booking (Aturan 6.2):** Validasi ketersediaan stok fisik tidak mengandalkan trigger database statis, melainkan query dinamis irisan tanggal sewa melalui `AvailabilityService`:
   $$\text{Tersedia}(X) = \text{Stok Total}(X) - \text{Stok Rusak}(X) - \sum \text{Qty}(\text{Sewa Berstatus Dikonfirmasi/Dipinjam pada rentang beririsan})$$
2. **Perlindungan Riwayat Transaksi (Aturan 6.5):** Transaksi sewa dilindungi dari operasi `DELETE` permanen. Pembatalan hanya dapat dilakukan melalui perubahan status menjadi `dibatalkan` demi integritas laporan keuangan.
3. **Penyusutan Inventaris Otomatis (Aturan 6.4):** Saat barang kembali berstatus `hilang`, sistem secara otomatis mengurangi kuantitas `total_stock` dan membuat mutasi riwayat `stock_adjustments` bertipe `afkir`.
