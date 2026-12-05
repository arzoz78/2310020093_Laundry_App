# Pertemuan 2 — Catatan

## Tujuan
Data dasar siap dipakai untuk order.

## Yang sudah selesai

### Penugasan (dari Pertemuan 1)
- Tambah cabang ke-3: **Pontianak (PNK)**
- Tambah role: **keuangan**
- Akun baru: admin.pnk, kasir.pnk, operator.pnk, keuangan (akses semua cabang)

### Materi Pertemuan 2
- **Tabel baru**: customers, service_categories, services, branch_service_prices, payment_methods
- **Model**: Customer, ServiceCategory, Service, BranchServicePrice, PaymentMethod (dengan relasi)
- **Seeder**: 
  - Kategori: Kiloan, Satuan, Sepatu, Karpet
  - Layanan: Cuci Setrika Kiloan, Setrika Saja, Kemeja, Jas, Deep Clean Sepatu, Cuci Karpet
  - Harga khusus cabang: SMD (CSK 9000, STS 6000, JAS 30000), PNK (CSK 7000, DCS 40000)
  - Metode bayar: Tunai, QRIS, Transfer Bank, E-Wallet
  - Pelanggan: 4 contoh (regular, member, corporate)
- **PricingService**: `priceFor(branchId, serviceId)` — pakai harga cabang jika ada, fallback ke base_price
- **CRUD Master Data**: Pelanggan, Layanan, Harga Cabang, Metode Bayar (controller + view + route + menu sidebar)

## Verifikasi
- ✅ Harga cabang B (SMD) berbeda dengan pusat (uji lewat test)
- ✅ Pelanggan bisa dicari berdasarkan nama atau no HP
- ✅ 38 test lulus (BranchScopeTest, CustomerTest, ServiceTest, BranchServicePriceTest, PaymentMethodTest)

## Akun demo (password: password)
- owner@laundry.test — akses semua cabang (dropdown)
- admin.bjm / kasir.bjm / operator.bjm @laundry.test — Balikpapan
- kasir.smd@laundry.test — Samarinda
- admin.pnk / kasir.pnk / operator.pnk @laundry.test — Pontianak
- keuangan@laundry.test — akses semua cabang

## Catatan untuk pertemuan berikutnya
- PricingService dipakai saat membuat order (Pertemuan 3) untuk menghitung harga
- BranchContext::scope() tetap dipakai untuk membatasi data per cabang
