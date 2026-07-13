# UI GUIDELINE - Aplikasi Manajemen Laundry (LaundryOS)

Dokumen ini menjadi acuan visual dan interaksi untuk seluruh halaman LaundryOS, dibangun di atas Laravel Blade + Livewire dan mengikuti struktur pada `design.md`.

---

## 1. Prinsip Desain

1. **Cepat dibaca (glanceable).** Kasir dan staf produksi bekerja sambil melayani pelanggan — informasi penting (status, angka, alert) harus terbaca dalam hitungan detik.
2. **Minim klik.** Alur transaksi (POS) adalah jalur tersibuk, jadi form dan navigasi harus sesingkat mungkin.
3. **Konsisten lintas peran.** Owner, Kasir, dan Staf Produksi memakai sistem visual yang sama; yang membedakan hanya menu dan hak akses yang tampil.
4. **Aman dari kesalahan.** Aksi yang mengubah tagihan/stok (update berat, stok keluar) harus punya konfirmasi dan jejak audit yang terlihat.

---

## 2. Struktur Layout: Sidebar Navigation

Navigasi utama dipindahkan dari navbar atas menjadi **sidebar tetap di kiri layar**, karena aplikasi ini dipakai di desktop/kasir dengan banyak modul (Dashboard, Pesanan, Inventaris, Pelanggan, Pengaturan) yang perlu selalu terlihat dan cepat diakses tanpa dropdown.

### 2.1 Anatomi Layout

```
┌──────────────┬──────────────────────────────────────────┐
│              │  Topbar: judul halaman + info user        │
│              ├──────────────────────────────────────────┤
│   SIDEBAR    │                                            │
│   (240px)    │              KONTEN HALAMAN                │
│              │                                            │
│              │                                            │
└──────────────┴──────────────────────────────────────────┘
```

- **Sidebar**: lebar tetap `240px` (desktop), collapsible ke `72px` (icon-only) lewat tombol toggle di bagian bawah sidebar.
- **Topbar**: tinggi `56px`, isi: judul halaman aktif (kiri), nama outlet/shift (tengah/opsional), avatar + nama user + tombol logout (kanan).
- **Konten halaman**: padding `24px`, max-width mengikuti lebar sisa layar, scroll independen dari sidebar.

### 2.2 Isi Sidebar

Urutan menu dari atas ke bawah:

1. **Logo/nama outlet** (header sidebar, tinggi 56px, sejajar topbar)
2. **Menu utama** (ikon + label):
   - Dashboard (`ti-layout-dashboard`)
   - Pesanan (`ti-shirt`) — badge angka jumlah order aktif di sisi kanan menu
   - Inventaris (`ti-box`) — badge merah kecil jika ada item stok rendah
   - Pelanggan (`ti-users`)
3. **Separator**
4. **Menu sekunder**:
   - Pengaturan (`ti-settings`) — hanya tampil untuk role Owner
5. **Footer sidebar**: avatar user, nama, role (badge kecil), tombol collapse/expand

### 2.3 Aturan Visibilitas Menu (mengikuti Role & Permission Spatie)

| Menu | Owner | Kasir | Staf Produksi |
|---|---|---|---|
| Dashboard | ✓ | ✓ | ✓ (ringkas) |
| Pesanan | ✓ | ✓ | ✓ (hanya edit berat/status) |
| Inventaris | ✓ | ✓ (view) | ✓ (stok keluar) |
| Pelanggan | ✓ | ✓ | – |
| Pengaturan | ✓ | – | – |

Menu yang tidak diizinkan **disembunyikan sepenuhnya** (bukan disabled), dicek lewat `@can()` di Blade sidebar component.

### 2.4 Status & Interaksi Sidebar

| State | Visual |
|---|---|
| Menu aktif | Background `--bg-accent`, teks & ikon `--text-accent`, indikator garis vertikal 3px di sisi kiri item |
| Menu hover | Background `--surface-1` |
| Menu default | Teks `--text-secondary`, ikon `--text-muted` |
| Sidebar collapsed | Hanya ikon tampil, label muncul sebagai tooltip saat hover |
| Badge notifikasi | Lingkaran kecil merah (`--fill-danger`) dengan angka putih, di kanan atas ikon menu |

### 2.5 Responsif

- **Desktop (≥1024px):** sidebar selalu terbuka, 240px.
- **Tablet (768–1023px):** sidebar default collapsed (icon-only), bisa di-expand manual.
- **Mobile (<768px):** sidebar tersembunyi, diakses lewat tombol hamburger di topbar, tampil sebagai overlay drawer dari kiri (menutupi konten, ada backdrop gelap).

---

## 3. Warna

**Warna dominan aplikasi adalah ungu (purple)** — dipakai sebagai warna aksen utama di sidebar aktif, tombol primary, tautan, ring fokus, header, dan elemen brand lainnya. Warna semantik (sukses/peringatan/bahaya) tetap memakai hijau/amber/merah agar makna status tidak ambigu — ungu tidak dipakai untuk status.

### 3.1 Skala Warna Ungu (Primary)

| Token | Hex (acuan) | Penggunaan |
|---|---|---|
| `--c-purple-50` | #F5F1FC | Background hover halus, highlight baris tabel |
| `--c-purple-100` | #EBE3FA | Background menu aktif sidebar, background badge/chip ungu |
| `--c-purple-200` | #D6C6F5 | Border/divider aksen ringan |
| `--c-purple-400` | #A67AE8 | Ikon aktif, elemen dekoratif grafik |
| `--c-purple-500` | #7C3AED | **Warna brand utama** — logo, indikator garis menu aktif |
| `--c-purple-600` | #6D28D9 | Tombol primary (default), link |
| `--c-purple-700` | #5B21B6 | Tombol primary (hover/pressed) |
| `--c-purple-800` | #4C1D95 | Teks di atas background ungu muda (mis. `purple-100`) |

### 3.2 Token Fungsional

| Token | Penggunaan |
|---|---|
| `--surface-0` | Background halaman (putih/off-white netral, bukan ungu, agar konten tetap fokus) |
| `--surface-1` | Background sidebar, kartu metrik (metric card) |
| `--surface-2` | Kartu konten (raised card), modal, tabel |
| `--border` | Garis pemisah standar (hairline) |
| `--text-primary` | Judul, teks utama |
| `--text-secondary` | Label, teks pendukung |
| `--text-muted` | Placeholder, caption |
| `--bg-accent` = `--c-purple-100` / `--text-accent` = `--c-purple-700` | Menu aktif, tautan, aksen interaktif utama |
| `--fill-accent` = `--c-purple-600` / `--on-accent` = putih | Tombol primary, indikator garis menu aktif, header sidebar |
| `--bg-success` / `--text-success` | Status "Selesai", stok aman |
| `--bg-warning` / `--text-warning` | Status "Sedang Dicuci", stok rendah, keterlambatan ringan |
| `--bg-danger` / `--text-danger` | Stok habis, keterlambatan berat, aksi hapus |

**Pemetaan warna status pesanan (tetap netral dari warna brand agar makna tidak tertukar):**

| Status | Warna |
|---|---|
| Baru | Biru (`c-blue`) |
| Sedang Dicuci | Kuning/Amber (`c-amber`) |
| Siap Diambil/Antar | Hijau muda (`c-green`, stop 100–400) |
| Selesai | Hijau tua (`c-green`, stop 600–800) |

Aturan:
- Teks di atas background berwarna selalu memakai stop yang lebih gelap dari ramp yang sama (contoh: teks di atas `purple-100` memakai `purple-700`/`800`, teks di atas `amber-100` memakai `amber-800`), tidak pernah hitam polos.
- Ungu dipakai maksimal pada satu elemen dominan per layar (sidebar + 1 tombol primary) agar tidak bersaing dengan warna status yang justru harus paling menonjol saat ada alert.
- Grafik pendapatan memakai ramp ungu (`purple-400` untuk bar biasa, `purple-600`/`700` untuk nilai tertinggi/highlight) agar selaras dengan brand tanpa tertukar dengan warna status.

---

## 4. Tipografi

| Level | Ukuran | Weight | Penggunaan |
|---|---|---|---|
| H1 | 22px | 500 | Judul halaman di topbar |
| H2 | 18px | 500 | Judul section dalam halaman (mis. "Pendapatan 7 hari terakhir") |
| H3 | 16px | 500 | Judul card/subsection |
| Body | 14–16px | 400 | Teks umum, isi form |
| Caption | 12–13px | 400 | Label field, metadata, timestamp |

Aturan: hanya dua bobot (400 dan 500), sentence case di semua label dan judul (bukan Title Case), tanpa tanda baca di akhir judul/label tombol.

---

## 5. Komponen UI

### 5.1 Metric Card (kartu angka dashboard)
- Background `--surface-1`, radius standar, padding `16px`.
- Label kecil (13px, `--text-secondary`) + ikon di atas, angka besar (24px/500) di bawah.

### 5.2 Status Badge
- Pill kecil, padding `3px 10px`, radius penuh (999px), font 12px.
- Warna mengikuti tabel status pada bagian 3.

### 5.3 Tabel Data (daftar pesanan, stok, pelanggan)
- Header tabel: teks 13px, `--text-secondary`, background `--surface-1`.
- Baris: border bawah hairline, bukan card terpisah per baris (dense list, sesuai prinsip "restraint").
- Hover baris: background `--surface-1`.
- Kolom aksi selalu di paling kanan.

### 5.4 Form
- Input tinggi 36px, radius standar, border hairline, fokus dengan ring aksen.
- Label di atas input (bukan di samping), 12px, `--text-secondary`.
- Field wajib diberi contoh nilai valid di placeholder, bukan teks instruksi generik.
- Validasi error tampil di bawah field, warna `--text-danger`, bahasa langsung ke solusi (contoh: "Nomor HP sudah terdaftar, gunakan pencarian pelanggan").

### 5.5 Tombol
- **Primary** (aksen): hanya 1 per layar/section — untuk aksi utama seperti "Simpan dan cetak nota".
- **Secondary**: aksi pendukung (batal, cetak ulang, edit).
- **Danger**: aksi merusak/menghapus data, selalu didahului dialog konfirmasi.
- Semua label tombol memakai kata kerja aktif: "Simpan pesanan", bukan "Submit" atau "OK".

### 5.6 Notifikasi & Alert
- **Alert stok rendah / overdue**: badge atau banner warna sesuai tingkat urgensi (kuning = peringatan, merah = kritis).
- **Toast konfirmasi aksi**: muncul singkat di pojok kanan atas, teks langsung ke hasil ("Pesanan disimpan", bukan "Pesanan berhasil disimpan!").

### 5.7 Timeline Audit (AuditTrailTimeline)
- List vertikal dengan garis penghubung tipis, tiap entri: ikon kecil, deskripsi perubahan, nama user, timestamp relatif ("2 jam lalu").

---

## 6. Ikonografi

- Menggunakan set ikon **Tabler Icons (outline)**, ukuran 18–20px untuk menu sidebar, 16px untuk inline label.
- Satu makna = satu ikon, dipakai konsisten (mis. `ti-shirt` selalu berarti modul Pesanan, tidak dipakai di konteks lain).
- Ikon dekoratif diberi `aria-hidden`, ikon dalam tombol tanpa label diberi `aria-label`.

---

## 7. Spacing & Grid

- Satuan dasar: kelipatan `4px`.
- Padding card: `16px` (metric card), `16–20px` (raised card).
- Gap antar card dalam grid: `12px`.
- Gap antar section dalam halaman: `24px`.
- Grid dashboard: `repeat(auto-fit, minmax(140px, 1fr))` untuk metric card agar menyesuaikan lebar konten setelah sidebar.

---

## 8. Aksesibilitas

- Kontras teks minimal memenuhi WCAG AA di kedua mode (terang/gelap).
- Semua elemen interaktif memiliki focus ring yang terlihat (keyboard navigation), termasuk item menu sidebar.
- Sidebar collapsed tetap dapat dioperasikan via keyboard (tab order logis, tooltip label muncul on-focus juga, bukan hanya on-hover).
- Mendukung `prefers-reduced-motion` — animasi expand/collapse sidebar dan toast dipercepat/dihilangkan jika preferensi ini aktif.

---

## 9. Mode Gelap

Seluruh token warna (surface, text, border, status, termasuk skala ungu) otomatis menyesuaikan mode gelap tanpa override manual. Tidak ada warna hex hardcode di komponen — semua lewat CSS variable/token sebagaimana didefinisikan di bagian 3.

Di mode gelap, `--fill-accent` dan `--bg-accent` bergeser ke stop ungu yang lebih terang (mis. `purple-400`/`purple-500`) agar kontrasnya tetap cukup di atas background gelap, sementara teks di atasnya tetap memakai stop tergelap yang tersedia dari ramp yang sama.
