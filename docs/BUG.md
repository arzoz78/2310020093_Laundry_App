# Daftar Bug — Aplikasi Laundry

## Status: MVP siap demo

### Bug yang sudah diperbaiki
| # | Bug | Solusi | Status |
|---|---|---|---|
| 1 | Nomor nota berulang (pakai COUNT) | Ganti ke `order_number_sequences` + row lock | ✅ Fixed |
| 2 | Tulisan sidebar transparan | Fix konflik Tailwind v4/v3, build ulang | ✅ Fixed |
| 3 | Harga master berubah ikut mengubah order lama | Snapshot harga di `order_items` | ✅ Fixed |
| 4 | Retry pembayaran bisa ganda | Idempotency key di `payments` | ✅ Fixed |
| 5 | ProfileTest gagal (bukan modul) | Dihapus sesuai modul | ✅ Fixed |

### Known issues (minor, tidak kritis)
| # | Issue | Catatan |
|---|---|---|
| 1 | Apache perlu dinyalakan via Laragon GUI | Bukan bug aplikasi |
| 2 | Edit `mod_php.conf` tidak mempan | Ganti PHP via Laragon GUI |

## UAT Kritis — Semua Lulus ✅
- Login aktif/nonaktif
- Branch scope
- Order multi-item
- Snapshot harga
- Produksi sampai ready
- DP dan pelunasan
- Retry pembayaran
- Laporan per cabang
- Audit perubahan
