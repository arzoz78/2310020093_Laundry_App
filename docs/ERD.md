# ERD MVP — Aplikasi Laundry

## Kelompok Tabel

### 1. Users & Cabang
- `branches` (code, name, phone, email, address, timezone, is_active)
- `roles` (name, description)
- `users` (name, email, password, role_id, is_active)
- `user_branch` (user_id, branch_id, is_default) — pivot

### 2. Pelanggan
- `customers` (name, phone, type, address, notes)

### 3. Layanan
- `service_categories` (name)
- `services` (service_category_id, code, name, unit, base_price, is_active)
- `branch_service_prices` (branch_id, service_id, price)
- `payment_methods` (code, name, type, is_active)

### 4. Order
- `orders` (branch_id, customer_id, order_number, status, payment_status, subtotal, total_amount, created_by)
- `order_items` (order_id, service_id, service_name_snapshot, unit_snapshot, quantity, unit_price, subtotal, status)

### 5. Produksi
- `item_status_histories` (order_item_id, from_status, to_status, note, changed_by)

### 6. Pembayaran
- `payments` (order_id, branch_id, payment_method_id, payment_number, amount, paid_at, status, idempotency_key)
- `cash_sessions` (branch_id, kasir_id, buka, tutup, kas_awal, kas_sistem, kas_fisik, selisih, status)

### 7. Audit
- `audit_logs` (user_id, branch_id, action, subject_type, subject_id, old_values, new_values, ip_address, user_agent)

### 8. Komplain
- `complaints` (order_id, item_id, description, status, resolution, photo_path)

## Relasi Utama
```
branches 1—N orders
branches 1—N users (via user_branch)
roles 1—N users
customers 1—N orders
orders 1—N order_items
orders 1—N payments
orders 1—N complaints
order_items 1—N item_status_histories
services 1—N order_items
payment_methods 1—N payments
```
