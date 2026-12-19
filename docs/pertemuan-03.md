# Pertemuan 3 — Order/POS, Snapshot Harga, Nomor Nota, Cetak Nota

## Tujuan
Kasir bisa membuat order multi-item dan mencetak nota.

## Yang sudah selesai

### 1. Tabel
- `orders` — branch_id, customer_id, order_number, received_at, estimated_completion_at, status, payment_status, subtotal, discount_amount, additional_fee, tax_amount, total_amount, notes, created_by
- `order_items` — order_id, service_id, **service_name_snapshot**, **unit_snapshot**, quantity, unit_price, discount_amount, additional_fee, subtotal, status, item_notes

### 2. Generator Nomor Nota
- Format: `LDR-{KODE_CABANG}-{YYYYMMDD}-{6 digit urut}`
- Contoh: `LDR-BJM-20261219-000001`
- Pakai **row lock** (SELECT ... FOR UPDATE pada tabel `order_number_sequences`) — **bukan COUNT(*)+1** yang bisa duplikat saat concurrent.

### 3. Form Order (POS)
- Pilih pelanggan
- Tambah item layanan (dinamis via JavaScript)
- Input qty/berat
- Server menghitung harga dari `PricingService` (harga cabang → fallback harga pusat)
- Simpan **snapshot** nama layanan, unit, harga

### 4. Simpan Transaction
- Order + item disimpan dalam `DB::transaction()` — kalau ada yang gagal, semua batal.

### 5. Halaman
- Daftar order (dengan pencarian no. nota / nama / no HP)
- Detail order
- **Cetak nota thermal 58mm** dengan print stylesheet (`@page { size: 58mm auto }`)

## Uji (4 poin sesuai modul) — SEMUA LULUS
| Uji | Hasil |
|---|---|
| Order multi-item tersimpan | ✅ |
| Ubah harga master, order lama tidak berubah (snapshot) | ✅ |
| Service tidak aktif ditolak | ✅ |
| Qty negatif ditolak | ✅ |

## Status test
**45 test lulus** (sebelumnya 41, bertambah 4 test order).

## Deliverable
Order baru, daftar order, detail order, nota thermal.
