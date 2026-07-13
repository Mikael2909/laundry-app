# PRD - Aplikasi Manajemen Laundry (LaundryOS)

## 1. Ringkasan Produk

**Nama Produk (sementara):** LaundryOS
**Jenis Produk:** Aplikasi web/desktop untuk manajemen operasional usaha laundry (POS, inventaris, pelanggan, dan dashboard pemantauan).

**Latar Belakang:**
Pemilik usaha laundry membutuhkan satu sistem terpadu untuk mencatat pesanan, memantau produksi cucian, mengelola stok bahan habis pakai, serta menyimpan data pelanggan agar operasional harian lebih cepat, akurat, dan mudah dipantau tanpa pencatatan manual di buku/Excel.

**Tujuan Produk:**
- Mempercepat proses input dan pencetakan nota pesanan.
- Memberikan visibilitas real-time terhadap status pesanan dan performa pendapatan.
- Mencegah kehabisan stok bahan operasional secara mendadak.
- Meningkatkan retensi pelanggan lewat data riwayat dan sistem member.

**Target Pengguna:**
- **Pemilik usaha** – memantau performa bisnis (dashboard, laporan pendapatan).
- **Kasir/Admin** – input pesanan, cetak nota, kelola data pelanggan.
- **Staf produksi** – update berat aktual dan status pengerjaan cucian.

**Stack Teknologi:**
- **Framework:** Laravel (PHP), sebagai backend & rendering aplikasi.
- **Autentikasi:** Laravel Breeze (login, register, reset password, verifikasi email) dengan stack Blade + Alpine.js atau Blade + Livewire, disesuaikan kebutuhan interaktivitas form.
- **Otorisasi Role & Permission:** `spatie/laravel-permission` untuk mengelola role (Owner, Kasir, Staf Produksi) dan permission granular per fitur.
- **Audit Trail / Log Aktivitas:** `spatie/laravel-activitylog` untuk mencatat histori perubahan data penting (berat aktual, harga, stok, status order).
- **Media/File (opsional):** `spatie/laravel-medialibrary` jika ke depan dibutuhkan lampiran foto bukti cucian/komplain.
- **Database:** MySQL/MariaDB.

---

## 2. Tujuan & Metrik Keberhasilan (Goals & Success Metrics)

| Tujuan | Metrik |
|---|---|
| Mempercepat transaksi kasir | Waktu rata-rata input 1 order < 1 menit |
| Mengurangi kesalahan hitung tagihan | 0% selisih antara berat aktual dan tagihan akhir |
| Mencegah stok habis mendadak | Alert stok rendah muncul minimal H-3 sebelum habis |
| Meningkatkan repeat order pelanggan | Naiknya jumlah pelanggan member per bulan |
| Pemilik dapat memantau bisnis tanpa hadir di lokasi | Dashboard dapat diakses kapan saja, data real-time |

---

## 3. Ruang Lingkup Fitur (Scope)

### 3.1 Dashboard Utama (Pusat Kendali)
**Deskripsi:** Halaman utama berisi ringkasan operasional dan finansial harian.

**Kebutuhan Fungsional:**
- FR-1.1: Sistem menampilkan 4 kartu status: **Orderan Baru**, **Sedang Dicuci**, **Siap Diambil/Antar**, **Selesai**, masing-masing menampilkan jumlah order real-time.
- FR-1.2: Setiap kartu status dapat diklik untuk menampilkan daftar order terkait.
- FR-1.3: Sistem menampilkan grafik pendapatan **harian** (7–30 hari terakhir) dan **bulanan** (12 bulan terakhir).
- FR-1.4: Sistem menampilkan daftar notifikasi pesanan yang **melewati estimasi waktu selesai** (overdue), diurutkan dari yang paling lama terlambat.
- FR-1.5: Notifikasi overdue dapat diklik untuk langsung menuju detail order tersebut.

**User Story:**
> Sebagai pemilik laundry, saya ingin melihat ringkasan status order dan pendapatan begitu membuka aplikasi, agar saya bisa cepat mengambil keputusan operasional.

---

### 3.2 Manajemen Pesanan (POS)
**Deskripsi:** Modul inti untuk transaksi order dari pelanggan.

**Kebutuhan Fungsional:**
- FR-2.1: Form order berisi: data pelanggan (cari/pilih existing atau input baru), jenis layanan (**kiloan** / **satuan**), berat/jumlah, catatan khusus (free text, misal "noda berat"), estimasi waktu selesai.
- FR-2.2: Sistem otomatis menghitung total harga berdasarkan kombinasi berat/jumlah × harga layanan yang dipilih.
- FR-2.3: Sistem menerapkan diskon otomatis jika pelanggan berstatus **Member**.
- FR-2.4: Sistem dapat mencetak nota ke **thermal printer** dengan pilihan ukuran kertas **58mm** atau **80mm**.
- FR-2.5: Nota berisi minimal: nama outlet, no. transaksi, tanggal, data pelanggan, rincian layanan & harga, total, status pembayaran (lunas/belum), estimasi selesai.
- FR-2.6: Staf produksi dapat **mengubah berat aktual** setelah penimbangan ulang di bagian produksi.
- FR-2.7: Perubahan berat aktual otomatis **mengubah total tagihan** dan memperbarui nota digital pelanggan.
- FR-2.8: Sistem mencatat histori perubahan berat (siapa yang mengubah, kapan, nilai sebelum/sesudah) untuk audit trail, menggunakan `spatie/laravel-activitylog` pada model Order.
- FR-2.9: Setiap order memiliki status yang dapat diubah manual: Baru → Sedang Dicuci → Siap Diambil/Antar → Selesai.

**User Story:**
> Sebagai kasir, saya ingin sistem otomatis menghitung total harga saat saya input berat cucian, agar tidak perlu menghitung manual dan mengurangi risiko salah hitung.

> Sebagai staf produksi, saya ingin mengubah berat aktual cucian setelah ditimbang ulang, agar tagihan pelanggan sesuai dengan berat sebenarnya.

---

### 3.3 Manajemen Inventaris
**Deskripsi:** Pencatatan stok bahan operasional laundry.

**Kebutuhan Fungsional:**
- FR-3.1: Sistem mencatat **stok masuk** (pembelian: nama barang, jumlah, satuan, harga beli, tanggal, supplier opsional).
- FR-3.2: Sistem mencatat **stok keluar** (pemakaian harian, otomatis atau manual — misal dikaitkan dengan jumlah order yang diproses).
- FR-3.3: Sistem menampilkan saldo stok terkini per item.
- FR-3.4: Admin dapat menentukan **batas minimum stok** per item.
- FR-3.5: Sistem menampilkan **alert/notifikasi** ketika stok mencapai atau di bawah batas minimum.
- FR-3.6: Alert stok rendah tampil di dashboard dan/atau halaman inventaris.

**User Story:**
> Sebagai pemilik laundry, saya ingin mendapat notifikasi saat stok deterjen menipis, agar saya bisa restock sebelum kehabisan dan mengganggu operasional.

---

### 3.4 Manajemen Pelanggan
**Deskripsi:** Basis data pelanggan dan riwayat transaksinya.

**Kebutuhan Fungsional:**
- FR-4.1: Sistem menyimpan data pelanggan: nama, nomor HP, alamat.
- FR-4.2: Pencarian pelanggan dapat dilakukan berdasarkan **nomor HP** (dengan auto-suggest saat mengetik) dari form order.
- FR-4.3: Setiap pelanggan memiliki status **Member** atau **Non-Member**.
- FR-4.4: Status Member otomatis memberikan **diskon khusus** yang diterapkan di POS saat transaksi.
- FR-4.5: Sistem menampilkan **riwayat pesanan** per pelanggan (tanggal, layanan, total, status).
- FR-4.6: Riwayat pesanan dapat diakses dari profil pelanggan untuk keperluan penelusuran komplain.

**User Story:**
> Sebagai kasir, saya ingin mencari pelanggan hanya dengan mengetik nomor HP, agar proses input order baru lebih cepat.

> Sebagai pemilik laundry, saya ingin melihat riwayat cucian seorang pelanggan, agar saya bisa menindaklanjuti komplain dengan data yang jelas.

---

## 4. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
|---|---|
| **Performa** | Perhitungan harga & pemuatan dashboard < 2 detik |
| **Ketersediaan** | Aplikasi dapat diakses selama jam operasional tanpa downtime signifikan |
| **Keamanan** | Autentikasi via Laravel Breeze; otorisasi role & permission via `spatie/laravel-permission` (Owner, Kasir, Staf Produksi) dengan hak akses berbeda per fitur |
| **Kompatibilitas** | Mendukung integrasi printer thermal 58mm & 80mm via browser/driver |
| **Skalabilitas** | Mendukung multi-outlet di masa depan (out of scope versi 1) |
| **Audit Trail** | Perubahan data penting (berat, harga, stok) tercatat dengan histori via `spatie/laravel-activitylog` |
| **Cadangan Data** | Data tersimpan di database MySQL/MariaDB dengan backup berkala |

---

## 5. Role & Hak Akses (Spatie Permission)

Menggunakan `spatie/laravel-permission` dengan model role dan permission granular. Role di-seed saat instalasi awal (`RolePermissionSeeder`).

| Role | Dashboard | POS | Inventaris | Pelanggan |
|---|---|---|---|---|
| Owner | Full | Full | Full | Full |
| Kasir | View | Full (buat/edit order) | View | Full |
| Staf Produksi | View (status only) | Edit berat & status order | Update stok keluar | View |

**Contoh daftar permission:**
- `dashboard.view`
- `order.create`, `order.edit`, `order.update-weight`, `order.update-status`, `order.print-receipt`
- `inventory.view`, `inventory.stock-in`, `inventory.stock-out`, `inventory.manage-threshold`
- `customer.view`, `customer.create`, `customer.edit`, `customer.manage-member`
- `settings.manage-users`, `settings.manage-services`

Pengecekan hak akses di controller/policy menggunakan middleware `permission:` bawaan Spatie, dan di Blade menggunakan direktif `@can`/`@role`.

---

## 6. Di Luar Cakupan (Out of Scope) — Versi 1
- Aplikasi mobile khusus pelanggan (self-order).
- Integrasi pembayaran digital/payment gateway.
- Manajemen multi-outlet/cabang.
- Fitur pengantaran (kurir/tracking real-time).
- Laporan pajak otomatis.

---

## 7. Alur Prioritas Pengembangan (Saran)

1. **Fase 1 (MVP):** Manajemen Pesanan (POS) + Manajemen Pelanggan dasar.
2. **Fase 2:** Dashboard Utama + integrasi printer thermal.
3. **Fase 3:** Manajemen Inventaris + notifikasi stok rendah.
4. **Fase 4:** Sistem member & diskon otomatis, grafik pendapatan lanjutan.

---

## 8. Open Questions
- Apakah dibutuhkan multi-outlet di masa depan?
- Apakah pembayaran dicatat sebagai lunas/belum saja, atau perlu metode pembayaran detail (cash/transfer/QRIS)?
- Apakah stok keluar dihitung otomatis berdasarkan resep pemakaian per kg cucian, atau input manual oleh staf?
- Berapa lama estimasi waktu selesai default per jenis layanan?
