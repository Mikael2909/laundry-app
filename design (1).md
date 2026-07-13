# DESIGN DOCUMENT - Aplikasi Manajemen Laundry (LaundryOS)

Dokumen ini menjabarkan arsitektur informasi, struktur halaman, alur pengguna, komponen UI, dan model data berdasarkan `prd.md`.

---

## 1. Stack Teknologi & Struktur Proyek

**Framework:** Laravel (versi terbaru LTS).
**Autentikasi:** Laravel Breeze (Blade + Alpine.js sebagai starter kit, dapat dikombinasikan dengan Livewire untuk komponen interaktif seperti pencarian pelanggan real-time dan preview nota).
**Otorisasi:** `spatie/laravel-permission` untuk role & permission.
**Audit Trail:** `spatie/laravel-activitylog` untuk mencatat perubahan berat, harga, dan stok.

### Struktur direktori inti (ringkas)
```
app/
├── Models/
│   ├── User.php                 (HasRoles - trait Spatie Permission)
│   ├── Customer.php
│   ├── Order.php                (LogsActivity - trait Spatie Activitylog)
│   ├── OrderWeightHistory.php
│   ├── InventoryItem.php
│   ├── InventoryTransaction.php
│   └── Service.php
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── OrderController.php
│   │   ├── InventoryController.php
│   │   └── CustomerController.php
│   ├── Requests/                (Form Request untuk validasi tiap fitur)
│   └── Middleware/               (memanfaatkan middleware `role:` & `permission:` bawaan Spatie)
├── Policies/                     (OrderPolicy, InventoryPolicy, CustomerPolicy)
├── Livewire/                     (opsional: PosForm, ReceiptPreview, LowStockAlert)
└── Services/
    └── PricingService.php        (logic kalkulasi harga terpusat)

database/
├── migrations/
├── seeders/
│   └── RolePermissionSeeder.php  (seed role & permission Spatie)
routes/
├── web.php                       (routes Breeze + fitur, dibungkus middleware auth + role)
```

### Autentikasi & Otorisasi (Breeze + Spatie)
- Route auth (login, register, reset password) di-generate otomatis oleh Breeze (`routes/auth.php`).
- Registrasi user baru dibatasi hanya oleh Owner (bukan self-register publik) — form tambah user ada di halaman Pengaturan.
- Setiap route fitur dibungkus middleware `role:` atau `permission:` dari `spatie/laravel-permission`, contoh:
```php
Route::middleware(['auth', 'permission:order.update-weight'])
    ->put('/orders/{order}/weight', [OrderController::class, 'updateWeight']);
```
- Blade menggunakan direktif `@can('order.update-weight')` untuk menyembunyikan elemen UI sesuai hak akses.
- Perubahan pada model `Order` (berat, status) dan `InventoryItem` (stok) otomatis tercatat lewat trait `LogsActivity` dari `spatie/laravel-activitylog`, ditampilkan di komponen **AuditTrailTimeline**.

---

## 2. Arsitektur Informasi (Sitemap)

```
LaundryOS
├── Auth (Laravel Breeze)
│   ├── Login
│   ├── Lupa Password
│   └── Reset Password
├── Dashboard
├── Pesanan (POS)
│   ├── Buat Pesanan Baru
│   ├── Daftar Pesanan (filter by status)
│   └── Detail Pesanan (update berat, status, cetak nota)
├── Inventaris
│   ├── Daftar Stok
│   ├── Stok Masuk (form)
│   └── Stok Keluar (form)
├── Pelanggan
│   ├── Daftar Pelanggan
│   ├── Tambah/Edit Pelanggan
│   └── Detail Pelanggan (riwayat pesanan)
└── Pengaturan
    ├── Layanan & Harga
    ├── Batas Minimum Stok
    └── Manajemen User/Role
```

---

## 3. Alur Pengguna Utama (User Flows)

### 2.1 Alur Membuat Pesanan Baru
```
Kasir buka POS → Cari pelanggan (nomor HP) 
   → [Ditemukan] pilih pelanggan 
   → [Tidak ditemukan] input data pelanggan baru
→ Pilih jenis layanan (kiloan/satuan) → Input berat/jumlah
→ Tambah catatan khusus (opsional)
→ Sistem hitung total otomatis (+ diskon member jika ada)
→ Konfirmasi → Cetak nota (thermal 58/80mm) → Order masuk status "Baru"
```

### 2.2 Alur Update Berat di Produksi
```
Staf produksi buka Detail Pesanan → Edit kolom "Berat Aktual"
→ Sistem hitung ulang total tagihan
→ Sistem simpan histori perubahan (lama → baru, waktu, oleh siapa)
→ Nota digital pelanggan otomatis ter-update
→ Staf ubah status pesanan → "Sedang Dicuci"
```

### 2.3 Alur Notifikasi Stok Rendah
```
Stok keluar dicatat (manual/otomatis) → Sistem cek saldo vs batas minimum
→ [Saldo ≤ minimum] Trigger alert → Muncul di Dashboard & halaman Inventaris
→ Owner melakukan pembelian → Input Stok Masuk → Alert hilang otomatis
```

### 2.4 Alur Pencarian Riwayat Pelanggan (Komplain)
```
Kasir/Owner buka Pelanggan → Cari via nomor HP
→ Buka Detail Pelanggan → Lihat Riwayat Pesanan (list + filter tanggal)
→ Klik salah satu pesanan → Lihat detail lengkap (untuk verifikasi komplain)
```

---

## 4. Rancangan Layar (Screen-by-Screen)

### 3.1 Dashboard
**Layout:** Grid atas berisi 4 kartu status, di bawahnya grafik pendapatan (tab: Harian/Bulanan), dan panel notifikasi overdue di sisi kanan/bawah.

| Elemen | Deskripsi |
|---|---|
| Card "Orderan Baru" | Angka besar + label + warna aksen biru |
| Card "Sedang Dicuci" | Angka besar + ikon mesin cuci + warna kuning |
| Card "Siap Diambil/Antar" | Angka besar + ikon paket + warna hijau muda |
| Card "Selesai" | Angka besar + ikon centang + warna hijau |
| Grafik Pendapatan | Line/bar chart, toggle Harian/Bulanan |
| Panel Notifikasi Overdue | List item: nama pelanggan, estimasi selesai, durasi keterlambatan, tombol "Lihat Order" |

**Interaksi:** klik kartu → filter otomatis ke halaman Daftar Pesanan sesuai status.

---

### 3.2 POS - Buat Pesanan Baru
**Layout:** Form 2 kolom — kiri input data, kanan ringkasan/preview nota real-time.

| Field | Tipe | Catatan |
|---|---|---|
| Cari Pelanggan | Search input (by no. HP) | Autocomplete + tombol "Pelanggan Baru" |
| Nama, No. HP, Alamat | Text input | Muncul jika pelanggan baru |
| Jenis Layanan | Toggle/Select | Kiloan / Satuan |
| Berat (kg) atau Jumlah (pcs) | Number input | Berubah sesuai jenis layanan |
| Catatan Khusus | Textarea | Placeholder: "misal: noda berat" |
| Estimasi Selesai | Date/time picker | Default otomatis sesuai jenis layanan |
| **Ringkasan (panel kanan)** | Read-only | Subtotal, Diskon Member (jika ada), Total |
| Tombol Aksi | Button | "Simpan & Cetak Nota" |

**Preview nota** di panel kanan ter-update live saat field diisi (real-time calculation).

---

### 3.3 Detail Pesanan
**Layout:** Header info pelanggan & status, lalu bagian editable untuk produksi, lalu histori aktivitas.

| Elemen | Deskripsi |
|---|---|
| Status Stepper | Baru → Sedang Dicuci → Siap Diambil/Antar → Selesai (klik untuk update) |
| Berat Aktual | Input number, editable oleh role Staf Produksi/Owner |
| Total Tagihan | Auto-update saat Berat Aktual berubah |
| Histori Perubahan | Timeline: "Berat diubah dari 3kg → 3.5kg oleh [nama], [waktu]" |
| Tombol Cetak Ulang Nota | Button |

---

### 3.4 Inventaris
**Layout:** Tabel daftar stok dengan indikator warna, tombol aksi di atas tabel.

| Kolom Tabel | Deskripsi |
|---|---|
| Nama Barang | Text |
| Saldo Stok | Angka + satuan |
| Batas Minimum | Angka |
| Status | Badge: Aman (hijau) / Rendah (kuning) / Habis (merah) |
| Aksi | Tombol "Stok Masuk" / "Stok Keluar" |

**Form Stok Masuk/Keluar:** modal berisi nama barang, jumlah, satuan, tanggal, (harga beli & supplier untuk stok masuk).

---

### 3.5 Pelanggan
**Layout:** Tabel daftar pelanggan + search bar nomor HP di atas.

| Kolom Tabel | Deskripsi |
|---|---|
| Nama | Text |
| No. HP | Text |
| Status | Badge Member / Non-Member |
| Total Transaksi | Angka |
| Aksi | Tombol "Lihat Detail" |

**Detail Pelanggan:** info profil (edit inline) + toggle status Member + tabel riwayat pesanan (tanggal, layanan, total, status, tombol lihat nota).

---

## 5. Komponen UI Reusable

Diimplementasikan sebagai Blade component (`resources/views/components/`) atau Livewire component untuk yang butuh interaktivitas/state.

- **StatusCard** — kartu ringkasan angka (dipakai di Dashboard). Blade component: `<x-status-card>`.
- **StatusBadge** — label warna untuk status order/stok/member. Blade component: `<x-status-badge>`.
- **SearchByPhone** — input pencarian dengan autocomplete nomor HP. Livewire component (`app/Livewire/SearchByPhone.php`) agar hasil pencarian real-time tanpa reload.
- **OrderStatusStepper** — komponen horizontal step untuk status pesanan. Blade component.
- **ReceiptPreview** — komponen preview nota, disesuaikan lebar 58mm/80mm sebelum cetak. Livewire component agar update live saat form diisi.
- **RevenueChart** — grafik dengan toggle periode (harian/bulanan). Blade + Chart.js, data disuplai controller/endpoint JSON.
- **LowStockAlert** — komponen notifikasi/badge untuk item stok rendah. Blade component.
- **AuditTrailTimeline** — daftar histori perubahan (berat, harga, stok), sumber data dari `spatie/laravel-activitylog` (`Activity::forSubject($order)->get()`).

---

## 6. Model Data (Skema Migration Laravel)

Nama tabel plural snake_case, primary key `id` (bigIncrements), timestamps `created_at`/`updated_at` bawaan Eloquent kecuali disebutkan lain.

### users (disediakan Breeze, ditambah trait `HasRoles` dari Spatie Permission)
```
id, name, email (unique), password, email_verified_at, created_at, updated_at
```

### roles, permissions, model_has_roles, model_has_permissions, role_has_permissions
```
Tabel bawaan spatie/laravel-permission, di-generate lewat migration publish package.
Role: owner, kasir, staf_produksi.
```

### activity_log
```
Tabel bawaan spatie/laravel-activitylog, menyimpan log_name, subject_type, subject_id,
causer_type, causer_id, properties (JSON: old/new value), created_at.
Digunakan untuk audit trail perubahan Order (berat, status) dan InventoryItem (stok).
```

### customers
```
id, nama, no_hp (unique), alamat, status_member (enum: member, non_member, default non_member),
diskon_persen (decimal, default 0), created_at, updated_at
```

### services (master layanan & harga)
```
id, nama_layanan, jenis (enum: kiloan, satuan), harga_per_unit (decimal),
estimasi_durasi_jam (integer), created_at, updated_at
```

### orders
```
id, customer_id (FK -> customers), service_id (FK -> services),
jenis_layanan (enum: kiloan, satuan), berat_input (decimal, nullable),
berat_aktual (decimal, nullable, diisi saat produksi),
catatan (text, nullable), subtotal (decimal), diskon (decimal), total (decimal),
status (enum: baru, sedang_dicuci, siap, selesai, default baru),
estimasi_selesai (datetime), created_by (FK -> users), created_at, updated_at
```
Model `Order` menggunakan trait `LogsActivity` (Spatie Activitylog) sehingga tidak perlu tabel histori berat terpisah — histori otomatis tersimpan di `activity_log` dan ditampilkan lewat `AuditTrailTimeline`.

### inventory_items
```
id, nama_barang, satuan, saldo_stok (decimal), batas_minimum (decimal), updated_at
```

### inventory_transactions
```
id, inventory_item_id (FK -> inventory_items), tipe (enum: masuk, keluar),
jumlah (decimal), harga_beli (decimal, nullable), supplier (string, nullable),
tanggal (date), dicatat_oleh (FK -> users), created_at
```

---

## 7. Pertimbangan Teknis

| Aspek | Rekomendasi |
|---|---|
| **Cetak Thermal** | Gunakan Web Print API / library JS seperti `escpos` via koneksi browser-to-printer (USB/Bluetooth) dari halaman Blade, sediakan view nota terpisah (`resources/views/receipts/58mm.blade.php` dan `80mm.blade.php`) |
| **Real-time Dashboard** | Gunakan Livewire polling (`wire:poll`) untuk update ringan, atau Laravel Echo + broadcasting (Pusher/Reverb) jika dibutuhkan update multi-user secara live |
| **Kalkulasi Harga** | Logic kalkulasi terpusat di `app/Services/PricingService.php`, dipanggil dari `OrderController` maupun saat update berat aktual, agar konsisten |
| **Role-based Access** | Middleware `role:` dan `permission:` dari `spatie/laravel-permission` diterapkan di `routes/web.php` dan/atau Policy per model (`OrderPolicy`, `InventoryPolicy`) |
| **Audit Trail** | Model `Order` dan `InventoryItem` memakai trait `LogsActivity`; konfigurasi atribut yang di-log lewat method `getActivitylogOptions()` |
| **Validasi Form** | Gunakan Form Request Laravel (`StoreOrderRequest`, `UpdateWeightRequest`, dll) agar validasi terpisah dari controller |
| **Seed Data Awal** | `RolePermissionSeeder` untuk role/permission, `ServiceSeeder` untuk master layanan default |

---

## 8. Prinsip Desain Visual (UI Guidelines)

- **Warna status** konsisten di seluruh aplikasi: Biru (Baru), Kuning (Proses), Hijau muda (Siap), Hijau tua (Selesai), Merah (Stok habis/overdue).
- **Angka besar & jelas** pada kartu dashboard — prioritas keterbacaan cepat (glanceable).
- **Form order sesederhana mungkin** — minim klik, auto-focus ke field pencarian pelanggan saat halaman dibuka.
- **Preview nota real-time** membantu kasir mengecek kesalahan sebelum cetak.
- **Alert stok rendah** tampil menonjol (badge merah/kuning) tapi tidak mengganggu (non-blocking notification).
