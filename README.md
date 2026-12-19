# 🧺 Aplikasi Laundry — Multi Cabang

**Praktikum Web 2026** — Implementasi aplikasi manajemen laundry multi-cabang berbasis **Laravel 13**.

Repository ini merupakan hasil pengerjaan modul *Praktek Laundry* (Pertemuan 1–8), mencakup autentikasi & role, master data, order/POS, produksi, pembayaran, laporan, keamanan, hingga dokumentasi & UAT.

---

## 🚀 Teknologi

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13.44 |
| Bahasa | PHP 8.3 |
| Database | MySQL |
| Frontend | Blade + Tailwind CSS |
| Auth | Laravel Breeze |
| Testing | PHPUnit (57 test) |

---

## ✨ Fitur Utama

- **Autentikasi & Role** — Owner, Keuangan, Admin Cabang, Kasir, Operator
- **Multi-Cabang** — Branch scope (data tiap cabang terisolasi, owner bisa konsolidasi)
- **Master Data** — Pelanggan, layanan, harga khusus per cabang, metode bayar
- **Order / POS** — Form multi-item, snapshot harga, nomor nota otomatis, cetak nota thermal 58mm
- **Produksi & QC** — Status item (diterima → siap diambil), riwayat status, penyerahan
- **Pembayaran** — DP & pelunasan, status bayar, idempotency key, sesi kas (buka/tutup)
- **Laporan & Dashboard** — Dashboard cabang & owner, laporan harian/per layanan/per metode/piutang, ekspor CSV
- **Keamanan** — Audit log, Policy/Gate, komplain dengan validasi upload

---

## 📊 Progres Modul

| # | Pertemuan | Status |
|---|---|---|
| 1 | Auth, Cabang, Branch Scope | ✅ |
| 2 | Master Data | ✅ |
| 3 | Order/POS & Cetak Nota | ✅ |
| 4 | Produksi, Status Item, QC | ✅ |
| 5 | Pembayaran, DP, Sesi Kas | ✅ |
| 6 | Laporan & Dashboard | ✅ |
| 7 | Keamanan, Audit, Komplain | ✅ |
| 8 | Deployment, UAT, Dokumentasi | ✅ |

---

## 🛠️ Cara Menjalankan

```bash
# 1. Clone repository
git clone https://github.com/arzoz78/2310020093_Laundry_App.git
cd 2310020093_Laundry_App

# 2. Install dependency
composer install
npm install && npm run build

# 3. Salin file environment
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan konfigurasi database di .env, lalu migrasi + seed
php artisan migrate --seed
php artisan storage:link

# 5. Jalankan server
php artisan serve
```

---

## 📁 Dokumentasi

Dokumen lengkap tersedia di folder [`docs/`](docs/):

- [`ERD.md`](docs/ERD.md) — Diagram relasi database
- [`MANUAL.md`](docs/MANUAL.md) — Daftar user demo & panduan penggunaan
- [`BUG.md`](docs/BUG.md) — Daftar bug & status
- [`pertemuan-01 s/d 08.md`](docs/) — Catatan pengerjaan tiap pertemuan

---

## ✅ Pengujian

Jalankan seluruh test suite:

```bash
php artisan test
```

> **57 test lulus** — mencakup autentikasi, branch scope, order, produksi, pembayaran, laporan, dan keamanan.

---

## 👤 Author

**Akbar** — NIM 2310020093
