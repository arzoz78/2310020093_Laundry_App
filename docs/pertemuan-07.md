# Pertemuan 7 — Keamanan, Audit Log, Komplain, dan Pengujian

## Tujuan
Aplikasi lebih aman dan dapat diuji.

## Yang sudah selesai

### 1. Tabel `audit_logs`
user_id, branch_id, action, subject_type, subject_id, old_values, new_values, ip_address, user_agent, created_at

### 2. Audit Service
`AuditService::log()` — mencatat perubahan penting (harga, diskon, pembatalan order, pembayaran, status) dengan IP & user agent.

### 3. Policy/Gate
- `orders.view`, `orders.create`, `orders.cancel`
- `payments.create`, `reports.export`, `users.manage`

### 4. Komplain
- `complaints` — order_id, item_id, deskripsi, status, resolusi, foto opsional
- Form komplain dengan **validasi upload**: MIME (jpg/png), ukuran maks 2MB
- Foto disimpan di **private storage** (`storage/app/private`)

### 5. Feature Test (sesuai modul)
- User nonaktif tidak bisa login
- Kasir cabang A tidak bisa akses cabang B
- Gate permissions terdefinisi

## Uji (sesuai modul) — SEMUA LULUS
| Uji | Hasil |
|---|---|
| User nonaktif tidak bisa login | ✅ |
| Kasir cabang A tidak bisa akses cabang B | ✅ |
| Gate permissions terdefinisi | ✅ |

## Status test
**57 test lulus** (sebelumnya 54, bertambah 3 test keamanan).

## Deliverable
Audit log, policy, komplain dasar, feature test.
