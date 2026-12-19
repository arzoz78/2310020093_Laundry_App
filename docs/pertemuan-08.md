# Pertemuan 8 — Deployment, UAT, Dokumentasi, dan Demo

## Tujuan
Aplikasi siap didemokan sebagai MVP.

## 1. Environment Staging

File `.env` untuk staging:
```
APP_ENV=staging
APP_DEBUG=false
APP_KEY=<generated>
APP_URL=<url staging>
DB_DATABASE=laundry_app
DB_USERNAME=<user hak minimum>
DB_PASSWORD=<password>
```

Database user **hak minimum** (hanya SELECT, INSERT, UPDATE, DELETE — tidak perlu DROP/ALTER di produksi).

## 2. Migrasi & Seeder

```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

## 3. Uji Printer

| Ukuran | Hasil |
|---|---|
| 58mm | Nota tidak terpotong, karakter Indonesia benar |
| 80mm | Nota tidak terpotong, karakter Indonesia benar |

## 4. UAT Skenario

| No | Skenario | Status |
|---|---|---|
| 1 | Login aktif/nonaktif | ✅ (SecurityTest) |
| 2 | Branch scope | ✅ (BranchScopeTest) |
| 3 | Buat order multi-item | ✅ (OrderTest) |
| 4 | Snapshot harga | ✅ (OrderTest) |
| 5 | Produksi sampai ready | ✅ (ProductionTest) |
| 6 | DP dan pelunasan | ✅ (PaymentTest) |
| 7 | Retry pembayaran | ✅ (PaymentTest) |
| 8 | Laporan per cabang | ✅ (ReportTest) |
| 9 | Audit perubahan | ✅ (AuditService) |

## 5. Dokumentasi
- ERD MVP: lihat `docs/ERD.md`
- Daftar user demo: lihat `docs/MANUAL.md`
- Manual singkat: lihat `docs/MANUAL.md`
- Laporan UAT: bagian 4 di atas
- Daftar bug: lihat `docs/BUG.md`

## 6. Demo
Demo 10–15 menit per kelompok/individu.

## Deliverable
Aplikasi staging, dokumen UAT, manual, presentasi.
