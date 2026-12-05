# Catatan Lanjut — Mulai Lagi di Sesi Berikutnya

Terakhir diperbarui: akhir sesi Pertemuan 2 + fondasi P3 (Des 2026).

## Posisi saat ini
- **P1 SELESAI** — auth, role, cabang, branch scope (403), layout dasar.
- **P2 SELESAI** — master data (customers, service_categories, services, branch_service_prices, payment_methods) + CRUD + PricingService.
- **P3 FONDASI** — tabel `orders` + `order_items` (snapshot harga), `OrderNumberGenerator` (format `LDR-XXX-YYYYMMDD-NNNNNN`, row lock via tabel `order_number_sequences`), model Order/OrderItem.
- **41 test hijau / 0 gagal.** ProfileTest sudah dihapus (bukan modul).

## Yang BELUM (lanjutan Pertemuan 3)
1. Form order: pilih pelanggan, tambah item, qty/berat, hitung harga via `PricingService`, simpan snapshot nama/unit/harga.
2. Simpan order + item dalam `DB::transaction()`.
3. Halaman daftar order + detail order.
4. Cetak nota 58mm dengan print stylesheet.
5. Uji: order multi-item tersimpan; ubah harga master → order lama tidak berubah; service nonaktif/tidak tersedia ditolak; qty negatif ditolak.

Setelah P3: P4 produksi/status item, P5 pembayaran, P6 laporan+dashboard.

## Teknis (jika terminal bermasalah)
- Setiap command: `export PATH="/c/laragon/bin/php/php-8.3.37-Win32-vs16-x64:/c/laragon/bin/composer:/c/Program Files/Git/bin:$PATH"` lalu `cd /c/laragon/www/laundry-app`.
- Tool shell (grep/ls/git) sering "not found" kalau PATH tertimpa.
- Kalau read_file/search_files error, pakai execute_code (Python os/open).
- Git branch `master`. Build CSS: `npm run build`.

## Akses & akun demo
- Web: `http://localhost/laundry-app/public/login`
- Password semua akun: `password`
- owner@laundry.test (dropdown semua cabang), keuangan@laundry.test, admin.bjm/kasir.bjm/operator.bjm, kasir.smd, admin.pnk/kasir.pnk/operator.pnk.
- 5 role, 3 cabang (BJM, SMD, PNK), 9 user.

## Catatan desain
- Kolom DB pakai konvensi Laravel (name/phone/code/is_active), bukan bahasa modul — jangan diganti.
- Login polos = sudah sesuai modul (pakai Breeze, modul tidak minta desain khusus).
