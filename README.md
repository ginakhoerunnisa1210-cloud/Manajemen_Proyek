# TukangAja — Sistem Informasi Kontraktor
Hasil integrasi 2 export Stitch (21 screen) menjadi struktur Laravel yang siap disambungkan ke MySQL.

## ⚠️ Cara pakai file ini (WAJIB DIBACA)
Sandbox tempat kode ini dibuat **tidak memiliki akses ke Packagist**, sehingga `composer install` tidak bisa dijalankan di sini. Folder ini hanya berisi **kode aplikasi** (views, routes, controllers, models, migrations) — bukan project Laravel yang lengkap dengan `vendor/`.

Langkah setup di komputer Anda:
```bash
composer create-project laravel/laravel proyek-tukangaja
cd proyek-tukangaja
# copy seluruh isi folder app/ hasil ini (resources, app, database, routes, bootstrap/providers.php)
# ke folder proyek-tukangaja, timpa file yang sama namanya

composer install
cp .env.example .env   # sudah disediakan di paket ini
php artisan key:generate
# atur DB_* di .env sesuai MySQL Anda, lalu buat database "tukangaja"
php artisan storage:link
php artisan migrate
php artisan db:seed --class=UserRoleSeeder
npm install && npm run build   # jika pakai Vite default Laravel; kami tidak menyertakan asset build custom
php artisan serve
```
Akun demo (dari seeder): `owner@tukangaja.test`, `pm@tukangaja.test`, `admin@tukangaja.test` — password `password`.

---

## TAHAP 1 — Hasil Audit (ringkasan)
- 21 folder di 2 ZIP → 18 screen usable, 3 folder hanya berisi `DESIGN.md`.
- Ditemukan **3 design system berbeda** (ConstruX/biru/Inter, Konstruksi Pro/CONSTRUCTPRO, PROYEK KITA/CONSTRUCTA) — disatukan ke 1 desain monokrom (Hanken Grotesk + JetBrains Mono) sesuai keputusan Anda, lewat satu file config Tailwind terpusat (`resources/views/layouts/partials/tailwind-config.blade.php`).
- Ditemukan kesalahan pemetaan yang sempat terjadi lalu diperbaiki: `laporan_harian_daftar_laporan` (bukan `modul_laporan_harian`) adalah halaman daftar laporan yang sebenarnya; `modul_laporan_harian` adalah halaman create.
- 3 screen sumber tidak dipakai (by design, sesuai keputusan Anda):
  - `dashboard_main_layout_shell` — dibuang, digantikan `dashboard_utama` + `dashboard_proyek_padel_cigadung`.
  - `halaman_detail_proyek_overview_2` — superseded oleh `halaman_detail_proyek_overview_1`.
  - `buat_laporan_harian_baru` (desain ConstruX) — superseded oleh `modul_laporan_harian` (desain mayoritas).

## Struktur Folder Final
```
resources/views/
├── layouts/
│   ├── app.blade.php            (layout utama, sidebar+topbar shared)
│   ├── guest.blade.php          (layout login, tanpa sidebar)
│   └── partials/ (sidebar, topbar, tailwind-config)
├── components/ (button, card, table, modal, notification, status-badge, form-group)
├── auth/login.blade.php
├── dashboard/index.blade.php
├── proyek/ (index, show, dashboard, create*, edit*)
├── rab/show.blade.php
├── progress/show.blade.php
├── keuangan/index.blade.php
├── barang/index.blade.php
├── absensi/index.blade.php
├── laporan/ (index, create, show)
├── dokumentasi/index.blade.php
└── settings/index.blade.php

app/
├── Http/Controllers/ (11 controller)
├── Http/Middleware/EnsureUserHasRole.php
├── Models/ (11 model)
└── Providers/AuthServiceProvider.php (Gate per role)

database/
├── migrations/ (11 file)
└── seeders/ (UserRoleSeeder, DatabaseSeeder)

routes/web.php
```
`*` = create.blade.php & edit.blade.php pada modul Proyek **tidak punya desain Stitch sumber** → dibuat sebagai form fungsional minimal dan ditandai jelas "UI belum tersedia" di dalam halamannya (Tahap 5), bukan didesain ulang sepihak.

## Daftar Halaman yang Berhasil Diintegrasikan (15)
Login, Dashboard Utama, Dashboard Proyek, Daftar Proyek, Detail Proyek (dgn tab RAB/Kurva S/Keuangan/Progress/Dokumentasi), Detail RAB, Progress & Kurva S, Keuangan, Barang/Gudang, Absensi, Daftar Laporan Harian, Buat Laporan Harian, Detail Laporan Harian, Dokumentasi, Pengaturan Identitas Perusahaan.

## Daftar Route (routes/web.php)
`GET /login`, `POST /login`, `POST /logout`, `GET /dashboard`,
`GET|POST /proyek`, `GET /proyek/create`, `GET /proyek/{id}`, `GET /proyek/{id}/dashboard`, `GET /proyek/{id}/edit`, `PUT|DELETE /proyek/{id}`,
`GET|POST /proyek/{id}/rab`, `DELETE /proyek/{id}/rab/{item}`,
`GET|POST /proyek/{id}/progress`,
`GET|POST /keuangan`,
`GET|POST /barang`, `POST /barang/{id}/mutasi`,
`GET|POST /absensi`,
`GET /laporan-harian`, `GET /laporan-harian/create`, `POST /laporan-harian`, `GET /laporan-harian/{id}`,
`GET|POST /dokumentasi`,
`GET|PUT /pengaturan`

## Daftar Controller (11)
AuthController, DashboardController, ProyekController, RabController, ProgressController, KeuanganController, BarangController, AbsensiController, LaporanHarianController, DokumentasiController, SettingsController

## Daftar Model (11) & Relasi
User (role: owner/project_manager/admin) → hasMany Proyek
Proyek → hasMany RabItem, ProgressUpdate, KeuanganTransaksi, Absensi, LaporanHarian, Dokumentasi; belongsTo User (PM)
RabItem, ProgressUpdate, KeuanganTransaksi, Absensi, LaporanHarian, Dokumentasi → belongsTo Proyek
Barang → hasMany BarangMutasi
PengaturanPerusahaan (singleton via `::current()`)

## Migration yang Dibuat (11)
1. `add_role_to_users_table` — **hanya menambah kolom**, tidak membuat tabel `users` baru (mengikuti instruksi Tahap 7/10)
2. `create_proyeks_table`
3. `create_rab_items_table`
4. `create_progress_updates_table` — ⚠️ **lihat catatan konflik di bawah**
5. `create_keuangan_transaksis_table`
6. `create_barangs_table`
7. `create_barang_mutasis_table`
8. `create_absensis_table`
9. `create_laporan_harians_table`
10. `create_dokumentasis_table`
11. `create_pengaturan_perusahaans_table`

## ⚠️ Konflik / Hal yang Perlu Diperiksa Manual (Tahap 7 & 10)
Karena **tidak ada project Laravel existing yang di-upload** untuk diaudit, seluruh migration di atas adalah asumsi baru. Sebelum menjalankan `migrate` di project yang sudah punya data:
1. **Progress**: jika project existing Anda sudah punya tabel progress lain (mis. `progress_harians`), **JANGAN** jalankan migration #4 — sesuaikan `ProgressUpdate` model & `ProgressController` untuk memakai tabel existing tersebut. Ini sudah diperingatkan langsung di komentar migration-nya.
2. **users.role**: migration #1 mengasumsikan tabel `users` bawaan Laravel sudah ada dan belum punya kolom `role`. Jika sudah ada kolom serupa (mis. `user_type`), sesuaikan/skip migration ini.
3. Semua migration lain (`proyeks`, `rab_items`, dst) adalah tabel baru — aman dijalankan di database kosong, tapi periksa dulu apakah nama tabel ini sudah dipakai project existing Anda.

## Role & Authorization (Tahap 8)
Diterapkan di backend lewat Laravel `Gate` (`app/Providers/AuthServiceProvider.php`) dan dipanggil via `$this->authorize()` di controller — bukan hanya sembunyikan tombol di frontend:
- **Owner**: akses baca ke semua modul (termasuk Keuangan/Barang/Absensi/Laporan lewat gate yang sama dengan Admin), TIDAK lolos gate `manage-proyek`/`manage-rab`/`manage-progress`, dan satu-satunya role yang lolos `manage-settings`.
- **Project Manager**: lolos `manage-proyek`, `manage-rab`, `manage-progress`.
- **Admin**: lolos `access-keuangan`, `access-barang`, `access-absensi`, `access-laporan`.

⚠️ Limitasi yang jujur perlu disebut: gate `access-keuangan` dkk saat ini sama untuk read & write (Owner ikut lolos), jadi Owner belum 100% read-only di level Gate untuk 4 modul itu — perlu gate terpisah (`view-keuangan` vs `manage-keuangan`) jika Anda ingin Owner benar-benar tidak bisa submit form di modul tersebut.

## Data Dinamis (Tahap 9) — Status per Modul
| Modul | Status |
|---|---|
| Dashboard, Daftar Proyek | ✅ Terhubung penuh ke DB |
| Detail Proyek, Dashboard Proyek | ✅ Terhubung penuh, termasuk mini Kurva S dari data asli |
| RAB | ✅ Terhubung penuh (tabel, total, form tambah, hapus) |
| Progress & Kurva S | ✅ Terhubung — **SVG Kurva S digambar dinamis** dari `progress_updates`, bukan lagi path statis |
| Keuangan | ✅ Terhubung penuh (tabel, filter, form, pagination) |
| Barang/Gudang | ✅ Terhubung penuh (stok, status rendah otomatis, mutasi) |
| Absensi | ✅ Terhubung penuh (filter tanggal/proyek, form catat) |
| Laporan Harian (index/create/show) | ✅ Terhubung penuh, termasuk upload foto ke storage |
| Dokumentasi | ✅ Terhubung penuh (upload file, galeri dinamis, filter) |
| Pengaturan | ✅ Terhubung penuh (form update + live preview kop surat) |

## Fitur yang BELUM Terhubung / "UI Belum Tersedia"
Ditandai eksplisit di dalam halaman masing-masing, bukan dihapus diam-diam:
- Form **create/edit Proyek** — tidak ada desain Stitch sumber, dibuat form minimal fungsional.
- **Penggunaan Material** & **Peralatan** di Laporan Harian — Stitch mendesainnya tapi tidak ada tabel relasi di skema; ditandai catatan di UI, tidak dibuatkan tabel baru tanpa arahan.
- **Absensi Wajah (biometrik)** & **Upload Struk OCR** di Keuangan — tombol di-disable dengan label jelas.
- **Peta interaktif** lokasi proyek — placeholder ikon, belum terintegrasi Google Maps/sejenis.
- Export PDF/Excel di beberapa halaman (Laporan, Keuangan) — tombol asli dihapus/diarahkan ke fitur yang memang ada agar tidak menyesatkan pengguna.

## Error yang Ditemukan & Solusinya
| Error | Solusi yang diterapkan |
|---|---|
| Kesalahan pemetaan awal: `modul_laporan_harian` sempat dipetakan ke route index padahal isinya form create | Diperbaiki dengan re-extract dari sumber yang benar (`laporan_harian_daftar_laporan` untuk index) |
| Div HTML tidak seimbang setelah beberapa kali edit manual pada `proyek/dashboard.blade.php` dan `dokumentasi/index.blade.php` | Dicek otomatis dengan script penghitung `<div>` vs `</div>` di semua file, ditemukan 2 file bermasalah, diperbaiki manual |
| Sandbox tidak bisa akses Packagist untuk `composer install` | Kode diserahkan sebagai app-layer saja; instruksi setup manual disediakan di atas |

## Catatan Desain
Warna, tipografi, layout, sidebar, navbar, tabel, tombol, dan ikon dipertahankan dari desain Stitch asli (Tahap 4). Sidebar & topbar sudah disatukan jadi 1 partial (`layouts/partials/sidebar.blade.php`, `topbar.blade.php`), tidak diduplikasi ke tiap halaman (Tahap 3).
