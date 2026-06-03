# Inventory Management System Documentation
---

# 1. Project Overview

Sistem ini dibuat untuk:

- Pencatatan barang masuk
- Pencatatan barang keluar
- Monitoring stok barang
- Monitoring minimum stok
- Export laporan PDF dan Excel
- Multi user login system

---

# 2. Main Features

## Authentication
- Login
- Logout
- Role User

## Master Data
- CRUD Barang
- CRUD Supplier
- Minimum Stock

## Transaction
- Barang Masuk
- Barang Keluar
- Stock Adjustment

## Inventory Control
- Current Stock
- Low Stock Alert
- Stock Card

## Reporting
- Export PDF
- Export Excel
- Transaction History

---

# 3. Database Structure

## users

```sql
users
------
id
name
email
password
role
created_at
updated_at
```

## items

```sql
items
------
id
part_code
item_name
description
uom
minimum_stock
current_stock
location
created_at
updated_at
```

## suppliers

```sql
suppliers
----------
id
supplier_name
phone
email
address
created_at
updated_at
```

## stock_ins

```sql
stock_ins
----------
id
item_id
supplier_id
qty
price
received_date
remarks
created_by
created_at
updated_at
```

## stock_outs

```sql
stock_outs
-----------
id
item_id
qty
used_for
remarks
used_date
created_by
created_at
updated_at
```

## stock_adjustments

```sql
stock_adjustments
------------------
id
item_id
adjustment_type
qty
remarks
created_by
created_at
updated_at
```

## activity_logs

```sql
activity_logs
--------------
id
user_id
activity
description
created_at
```

---

# 4. Database Relationship

```text
users
  │
  ├── stock_ins
  ├── stock_outs
  └── activity_logs

items
  │
  ├── stock_ins
  ├── stock_outs
  └── stock_adjustments

suppliers
  │
  └── stock_ins
```

---

# 5. Flow Sistem Inventory

```text
┌───────────────────┐
│       LOGIN       │
│ username/password │
└─────────┬─────────┘
          │
          ▼
┌───────────────────┐
│      DASHBOARD    │
│ - Total Stock     │
│ - Low Stock Alert │
│ - Recent Activity │
└───────┬─────┬─────┘
        │     │
        │     │
        │     ├─────────────────────────┐
        │                               │
        ▼                               ▼

┌───────────────────┐      ┌────────────────────┐
│   MASTER BARANG   │      │ TRANSAKSI BARANG   │
│                   │      │ MASUK              │
│ - Tambah Barang   │      │                    │
│ - Edit Barang     │      │ - Input Supplier   │
│ - Hapus Barang    │      │ - Input Qty        │
│ - Minimum Stock   │      │ - Harga Barang     │
└─────────┬─────────┘      └─────────┬──────────┘
          │                          │
          │                          ▼
          │               ┌────────────────────┐
          │               │ UPDATE STOCK       │
          │               │ STOCK += QTY       │
          │               └─────────┬──────────┘
          │                         │
          │                         ▼
          │
          ▼
┌────────────────────┐
│ TRANSAKSI BARANG   │
│ KELUAR             │
│                    │
│ - Pilih Barang     │
│ - Qty Keluar       │
│ - Project/Used For │
│ - Remarks          │
└─────────┬──────────┘
          │
          ▼
┌────────────────────┐
│ VALIDASI STOCK     │
│ Stock >= Qty ?     │
└─────────┬──────────┘
          │
          ▼
┌────────────────────┐
│ UPDATE STOCK       │
│ STOCK -= QTY       │
└─────────┬──────────┘
          │
          ▼
┌────────────────────┐
│ INVENTORY CONTROL  │
│                    │
│ - Current Stock    │
│ - Minimum Stock    │
│ - Reorder Alert    │
│ - Stock Card       │
└─────────┬──────────┘
          │
          ├─────────────────────┐
          │                     │
          ▼                     ▼

┌───────────────────┐   ┌────────────────────┐
│ EXPORT REPORT     │   │ NOTIFICATION       │
│                   │   │                    │
│ - Export PDF      │   │ - Low Stock Alert  │
│ - Export Excel    │   │ - Reorder Needed   │
│ - Print Report    │   │                    │
└─────────┬─────────┘   └────────────────────┘
          │
          ▼
┌───────────────────┐
│      LOGOUT       │
└───────────────────┘
```

---

# 6. Development Rules

## Rule 1 — Semua transaksi harus melalui database transaction

Gunakan:

```php
DB::transaction(function () {

});
```

Tujuan:
- Menghindari data corrupt
- Menjamin stock selalu sinkron

---

## Rule 2 — Jangan update stock manual dari frontend

Stock hanya boleh diupdate melalui:
- Barang masuk
- Barang keluar
- Stock adjustment

Tujuan:
- Menghindari manipulasi stock
- Menjaga integritas data

---

## Rule 3 — Validasi stock sebelum barang keluar

Contoh:

```php
if ($item->current_stock < $request->qty) {
    return error;
}
```

Tujuan:
- Mencegah stock minus

---

## Rule 4 — Gunakan foreign key

Contoh:

```php
item_id
supplier_id
created_by
```

Tujuan:
- Menjaga relasi database
- Mencegah orphan data

---

## Rule 5 — Semua transaksi harus punya histori

Gunakan:
- activity_logs
- created_by
- timestamps

Tujuan:
- Audit system
- Tracking user activity

---

## Rule 6 — Current stock jangan dihitung realtime dari transaction table

Gunakan field:

```sql
current_stock
```

Tujuan:
- Sistem lebih cepat
- Mengurangi query berat

---

## Rule 7 — Gunakan service layer

Jangan semua logic di controller.

Contoh:

```text
Controller
   ↓
Service
   ↓
Repository / Model
```

Tujuan:
- Code lebih rapi
- Mudah maintenance

---

# 7. Recommended Laravel Structure

```text
app/
├── Http
│   ├── Controllers
│   └── Requests
│
├── Models
│
├── Services
│
├── Repositories
│
├── Exports
│
└── Imports
---

# 9. Suggested Development Phase

## Phase 1
- Authentication
- CRUD Barang
- Barang Masuk
- Barang Keluar

## Phase 2
- Dashboard
- Low Stock Alert
- Export PDF
- Export Excel

## Phase 3
- Barcode
- Multi Warehouse
- Notification
- Approval System

---

# 10. Stock Formula

## Barang Masuk

```text
current_stock + qty
```

## Barang Keluar

```text
current_stock - qty
```

## Minimum Stock

```text
IF current_stock <= minimum_stock
SHOW WARNING
```

---

# 11. Recommended Packages

## Export Excel

```bash
composer require maatwebsite/excel
```

## Export PDF

```bash
composer require barryvdh/laravel-dompdf
```

---