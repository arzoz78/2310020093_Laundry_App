# Manual Singkat — Aplikasi Laundry

## Daftar User Demo

| Email | Password | Role | Cabang |
|---|---|---|---|
| owner@laundry.test | password | owner | semua |
| keuangan@laundry.test | password | keuangan | semua |
| admin.bjm@laundry.test | password | admin_cabang | BJM |
| kasir.bjm@laundry.test | password | kasir | BJM |
| operator.bjm@laundry.test | password | operator | BJM |
| kasir.smd@laundry.test | password | kasir | SMD |
| admin.pnk@laundry.test | password | admin_cabang | PNK |
| kasir.pnk@laundry.test | password | kasir | PNK |
| operator.pnk@laundry.test | password | operator | PNK |

## Alur Penggunaan

### 1. Login
Buka aplikasi → masukkan email & password → pilih cabang aktif (owner).

### 2. Master Data
- **Pelanggan**: tambah/ubah data pelanggan
- **Layanan**: atur jenis layanan & harga pusat
- **Harga Cabang**: atur harga khusus per cabang
- **Metode Bayar**: tunai, transfer, e-wallet

### 3. Buat Order (Kasir)
- Menu **Order / Kasir** → **Order Baru**
- Pilih pelanggan, tambah item layanan, isi qty
- Harga otomatis dari PricingService (harga cabang → pusat)
- Simpan → nomor nota otomatis `LDR-BJM-20261219-000001`

### 4. Cetak Nota
- Buka detail order → **Cetak Nota**
- Nota thermal 58mm (atau 80mm)

### 5. Produksi
- Menu **Produksi** → ubah status item (Diterima → Dicuci → ... → Siap Diambil)
- Semua item siap → order otomatis **ready**

### 6. Pembayaran
- Menu **Pembayaran** → bayar DP/pelunasan
- Status otomatis: unpaid → partial → paid

### 7. Laporan
- Menu **Laporan** → filter tanggal, ekspor CSV

## Kriteria Lulus MVP
✅ Login, branch scope, master data, order + nota, produksi, pembayaran, laporan dasar, audit, backup/restore, dan UAT kritis lulus.
