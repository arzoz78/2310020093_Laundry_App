# Riwayat Git — Pertemuan 1 s/d 8

| Pertemuan | Branch | Isi |
|---|---|---|
| 1 | pertemuan-01 | Auth, role, cabang, branch scope, layout dasar |
| 2 | pertemuan-02 | Master data (customers, services, harga cabang, metode bayar) |
| 3 | pertemuan-03 | Order/POS (form multi-item, snapshot harga), cetak nota 58mm |
| 4 | pertemuan-04 | Produksi (status item, histori), antrean, QC & penyerahan |
| 5 | pertemuan-05 | Pembayaran (payments+cash_sessions), idempotency key, sesi kas |
| 6 | pertemuan-06 | Dashboard cabang+owner, laporan, branch scope, ekspor CSV |
| 7 | pertemuan-07 | Audit log, Policy/Gate, komplain, feature test keamanan |
| 8 | pertemuan-08 | Deployment staging, UAT, dokumentasi, demo |

## Status Test
**57 test lulus** — semua modul P1 s/d P8 teruji.

## Cara Push ke GitHub
Setiap tahap di-commit per branch `pertemuan-0X` lalu merge ke `master` dan push:
```bash
git checkout -b pertemuan-0X
git add .
git commit -m "P0X: ..."
git checkout master
git merge pertemuan-0X
git push origin master
```
