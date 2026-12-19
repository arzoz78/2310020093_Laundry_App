# Pertemuan 5 — Pembayaran, DP, Pelunasan, dan Sesi Kas

## Tujuan
Uang masuk terlacak dan status bayar akurat.

## Yang sudah selesai

### 1. Tabel
- `payments` — order_id, branch_id, payment_method_id, payment_number, amount, paid_at, reference_number, status, received_by, **idempotency_key unik**
- `cash_sessions` — branch_id, kasir_id, buka, tutup, kas_awal, kas_sistem, kas_fisik, selisih, status

### 2. Form Pembayaran
- Nominal, metode, referensi
- Hitung sisa tagihan dengan **`lockForUpdate()`** (konsisten)

### 3. Status Pembayaran
`unpaid`, `partial`, `paid` — otomatis dihitung dari total pembayaran

### 4. Idempotency Key
Retry pembayaran **tidak membuat ganda** — key unik per transaksi

### 5. Buka/Tutup Kasir
- Kas awal saat buka
- Total penerimaan **tunai** vs kas fisik
- **Selisih** tercatat otomatis

## Uji (sesuai modul) — SEMUA LULUS
| Uji | Hasil |
|---|---|
| DP → status `partial` | ✅ |
| Pelunasan → status `paid` | ✅ |
| Retry pembayaran tidak duplikat | ✅ |

## Status test
**52 test lulus** (sebelumnya 49, bertambah 3 test pembayaran).

## Deliverable
Pembayaran, status bayar, sesi kas dasar.
