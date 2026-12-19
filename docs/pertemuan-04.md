# Pertemuan 4 — Produksi, Status Item, QC, dan Siap Diambil

## Tujuan
Cucian terlacak per tahap.

## Yang sudah selesai

### 1. Tabel `item_status_histories`
- order_item_id, from_status, to_status, note, changed_by, created_at

### 2. Status Item MVP (8 status)
`received`, `washing`, `drying`, `ironing`, `finishing`, `quality_check`, `ready`, `problem`

### 3. Antrean Produksi
- Halaman antrean per cabang
- Filter status & tanggal

### 4. Ubah Status via Service (bukan update langsung)
- `ProductionService::changeItemStatus()` menyimpan **histori** otomatis
- Setiap perubahan status tercatat (from_status, to_status, note, changed_by)

### 5. Ringkasan Status Order
- Semua item `ready` → order otomatis `ready`
- Ada item belum selesai → order `process`

### 6. QC & Penyerahan
- Halaman QC: order yang semua item siap
- Serahkan ke pelanggan → order `completed`

## Uji (sesuai modul) — SEMUA LULUS
| Uji | Hasil |
|---|---|
| Ubah status item, histori tercatat | ✅ |
| Semua item ready → order ready | ✅ |
| Tidak semua ready → order tetap process | ✅ |
| Penyerahan via QC → order completed | ✅ |

## Status test
**49 test lulus** (sebelumnya 45, bertambah 4 test produksi).

## Deliverable
Papan produksi dan pelacakan status.
