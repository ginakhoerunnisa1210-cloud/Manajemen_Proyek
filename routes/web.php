<?php

use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanHarianController;
use App\Http\Controllers\PekerjaController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\RabController;
use App\Http\Controllers\RabBobotController;
use App\Http\Controllers\RabCutFillController;
use App\Http\Controllers\RabRekapController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth (tanpa middleware auth)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Semua route di bawah ini WAJIB login (Tahap 6 & 8)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');

    // Perusahaan / Partner — CRUD Owner (gate 'manage-perusahaan'), lihat: Owner & PM (gate 'view-perusahaan')
    Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
        Route::get('/', [PerusahaanController::class, 'index'])->name('index');
        Route::get('/export', [PerusahaanController::class, 'export'])->name('export');
        Route::get('/export-pdf', [PerusahaanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/create', [PerusahaanController::class, 'create'])->name('create');
        Route::post('/', [PerusahaanController::class, 'store'])->name('store');
        Route::get('/{perusahaan}', [PerusahaanController::class, 'show'])->name('show');
        Route::get('/{perusahaan}/edit', [PerusahaanController::class, 'edit'])->name('edit');
        Route::put('/{perusahaan}', [PerusahaanController::class, 'update'])->name('update');
        Route::delete('/{perusahaan}', [PerusahaanController::class, 'destroy'])->name('destroy');
    });

    // Proyek — index/show untuk semua role (Owner: read-only),
    // create/update/delete dibatasi Gate 'manage-proyek' di controller (role: project_manager)
    Route::prefix('proyek')->name('proyek.')->group(function () {
        Route::get('/', [ProyekController::class, 'index'])->name('index');
        Route::get('/create', [ProyekController::class, 'create'])->name('create');
        Route::post('/', [ProyekController::class, 'store'])->name('store');
        Route::get('/{proyek}', [ProyekController::class, 'show'])->name('show');
        Route::get('/{proyek}/dashboard', [ProyekController::class, 'dashboardProyek'])->name('dashboard');
        Route::get('/{proyek}/edit', [ProyekController::class, 'edit'])->name('edit');
        Route::put('/{proyek}', [ProyekController::class, 'update'])->name('update');
        Route::delete('/{proyek}', [ProyekController::class, 'destroy'])->name('destroy');
    });

    // RAB — nested di bawah proyek (tab "RAB" pada halaman detail proyek)
    Route::prefix('proyek/{proyek}/rab')->name('rab.')->group(function () {
        Route::get('/', [RabController::class, 'show'])->name('show');
        Route::get('/export', [RabController::class, 'export'])->name('export');
        Route::get('/pdf', [RabController::class, 'pdf'])->name('pdf');
        Route::post('/import', [RabController::class, 'import'])->name('import');
        Route::post('/', [RabController::class, 'store'])->name('store');
        Route::put('/{rabItem}', [RabController::class, 'update'])->name('update');
        Route::delete('/{rabItem}', [RabController::class, 'destroy'])->name('destroy');

        // Rekap RAB
        Route::get('/rekap', [RabRekapController::class, 'show'])->name('rekap');
        Route::get('/rekap/export', [RabRekapController::class, 'export'])->name('rekap.export');
        Route::get('/rekap/pdf', [RabRekapController::class, 'pdf'])->name('rekap.pdf');

        // RAB Cut and Fill
        Route::get('/cut-fill', [RabCutFillController::class, 'show'])->name('cut-fill');
        Route::post('/cut-fill', [RabCutFillController::class, 'store'])->name('cut-fill.store');
        Route::get('/cut-fill/export', [RabCutFillController::class, 'export'])->name('cut-fill.export');
        Route::get('/cut-fill/pdf', [RabCutFillController::class, 'pdf'])->name('cut-fill.pdf');
        Route::put('/cut-fill/{cutFillItem}', [RabCutFillController::class, 'update'])->name('cut-fill.update');
        Route::delete('/cut-fill/{cutFillItem}', [RabCutFillController::class, 'destroy'])->name('cut-fill.destroy');

        // Bobot Pekerjaan Mingguan / Kurva-S
        Route::get('/bobot', [RabBobotController::class, 'show'])->name('bobot');
        Route::post('/bobot', [RabBobotController::class, 'store'])->name('bobot.store');
        Route::post('/bobot/setup-minggu', [RabBobotController::class, 'setupMinggu'])->name('bobot.setup-minggu');
        Route::get('/bobot/export', [RabBobotController::class, 'export'])->name('bobot.export');
        Route::get('/bobot/pdf', [RabBobotController::class, 'pdf'])->name('bobot.pdf');
    });

    // Progress & Kurva S — nested di bawah proyek
    Route::prefix('proyek/{proyek}/progress')->name('progress.')->group(function () {
        Route::get('/', [ProgressController::class, 'show'])->name('show');
        Route::get('/kurva-s', [ProgressController::class, 'kurvaS'])->name('kurva-s');
        Route::get('/data', [ProgressController::class, 'data'])->name('data');
        Route::get('/export', [ProgressController::class, 'export'])->name('export');
        Route::get('/pdf', [ProgressController::class, 'pdf'])->name('pdf');
        Route::post('/import', [ProgressController::class, 'import'])->name('import');
        Route::post('/', [ProgressController::class, 'store'])->name('store');
        Route::put('/{progress}', [ProgressController::class, 'update'])->name('update');
        Route::delete('/{progress}', [ProgressController::class, 'destroy'])->name('destroy');
    });

    // Keuangan — Admin & Owner (Tahap 8)
    Route::prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('/', [KeuanganController::class, 'index'])->name('index');
        Route::get('/export', [KeuanganController::class, 'export'])->name('export');
        Route::get('/pdf', [KeuanganController::class, 'pdf'])->name('pdf');
        Route::post('/', [KeuanganController::class, 'store'])->name('store');
        Route::get('/{keuangan}', [KeuanganController::class, 'show'])->name('show');
        Route::get('/{keuangan}/edit', [KeuanganController::class, 'edit'])->name('edit');
        Route::put('/{keuangan}', [KeuanganController::class, 'update'])->name('update');
        Route::delete('/{keuangan}', [KeuanganController::class, 'destroy'])->name('destroy');
    });

    // Barang / Gudang — Admin & Owner
    Route::prefix('barang')->name('barang.')->group(function () {
        Route::get('/', [BarangController::class, 'index'])->name('index');
        Route::get('/export', [BarangController::class, 'export'])->name('export');
        Route::get('/export-pdf', [BarangController::class, 'exportPdf'])->name('export-pdf');
        Route::post('/', [BarangController::class, 'store'])->name('store');
        Route::post('/mutasi-cepat', [BarangController::class, 'mutasiCepat'])->name('mutasi-cepat');
        Route::get('/scan-nota', [BarangController::class, 'scanNota'])->name('scan-nota');
        Route::post('/scan-nota', [BarangController::class, 'storeScanNota'])->name('scan-nota.store');
        Route::post('/{barang}/mutasi', [BarangController::class, 'mutasi'])->name('mutasi');
        Route::get('/{barang}/edit', [BarangController::class, 'edit'])->name('edit');
        Route::put('/{barang}', [BarangController::class, 'update'])->name('update');
        Route::delete('/{barang}', [BarangController::class, 'destroy'])->name('destroy');
    });

    // Absensi — Admin & Owner
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('index');
        Route::post('/', [AbsensiController::class, 'store'])->name('store');
        Route::post('/{absensi}/checkout', [AbsensiController::class, 'checkout'])->name('checkout');

        // Rekap bulanan & export Excel
        Route::get('/rekap', [AbsensiController::class, 'rekap'])->name('rekap');
        Route::get('/export', [AbsensiController::class, 'export'])->name('export');
        Route::get('/export-pdf', [AbsensiController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/slip-gaji/{pekerja}', [AbsensiController::class, 'slipGajiPreview'])->name('slip-gaji');
        Route::post('/slip-gaji/{pekerja}/cetak', [AbsensiController::class, 'slipGajiCetak'])->name('slip-gaji.cetak');

        // Absensi Wajah — Admin only (gate 'manage-absensi' dicek di controller)
        Route::get('/scan', [AbsensiController::class, 'scanPage'])->name('scan');
        Route::get('/scan/known-descriptors', [AbsensiController::class, 'knownDescriptors'])->name('scan.known-descriptors');
        Route::post('/scan/catat', [AbsensiController::class, 'catatDariWajah'])->name('scan.catat');

        Route::get('/{absensi}/edit', [AbsensiController::class, 'edit'])->name('edit');
        Route::put('/{absensi}', [AbsensiController::class, 'update'])->name('update');
        Route::delete('/{absensi}', [AbsensiController::class, 'destroy'])->name('destroy');
    });

    // Data Pekerja & Pendaftaran Wajah (Tahap 6) — Admin only (gate 'manage-pekerja')
    Route::prefix('pekerja')->name('pekerja.')->group(function () {
        Route::get('/', [PekerjaController::class, 'index'])->name('index');
        Route::get('/export', [PekerjaController::class, 'export'])->name('export');
        Route::get('/export-pdf', [PekerjaController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/create', [PekerjaController::class, 'create'])->name('create');
        Route::post('/', [PekerjaController::class, 'store'])->name('store');
        Route::get('/{pekerja}/edit', [PekerjaController::class, 'edit'])->name('edit');
        Route::put('/{pekerja}', [PekerjaController::class, 'update'])->name('update');
        Route::delete('/{pekerja}', [PekerjaController::class, 'destroy'])->name('destroy');
        Route::get('/{pekerja}/daftar-wajah', [PekerjaController::class, 'registerFace'])->name('registerFace');
        Route::post('/{pekerja}/daftar-wajah', [PekerjaController::class, 'storeFaceDescriptor'])->name('storeFaceDescriptor');
    });

    // Laporan Harian — Admin & Owner
    Route::prefix('laporan-harian')->name('laporan.')->group(function () {
        Route::get('/', [LaporanHarianController::class, 'index'])->name('index');
        Route::get('/export', [LaporanHarianController::class, 'export'])->name('export');
        Route::get('/export-pdf', [LaporanHarianController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/create', [LaporanHarianController::class, 'create'])->name('create');
        Route::post('/', [LaporanHarianController::class, 'store'])->name('store');
        Route::get('/{laporan}/pdf', [LaporanHarianController::class, 'pdf'])->name('pdf');
        Route::get('/{laporan}', [LaporanHarianController::class, 'show'])->name('show');
        Route::get('/{laporan}/edit', [LaporanHarianController::class, 'edit'])->name('edit');
        Route::put('/{laporan}', [LaporanHarianController::class, 'update'])->name('update');
        Route::delete('/{laporan}', [LaporanHarianController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('dokumentasi')->name('dokumentasi.')->group(function () {
        Route::get('/', [DokumentasiController::class, 'index'])->name('index');
        Route::get('/export', [DokumentasiController::class, 'export'])->name('export');
        Route::get('/export-pdf', [DokumentasiController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/file/{filename}', [DokumentasiController::class, 'serveFile'])->name('file')->where('filename', '.+');
        Route::post('/', [DokumentasiController::class, 'store'])->name('store');
        Route::get('/{dokumentasi}/edit', [DokumentasiController::class, 'edit'])->name('edit');
        Route::put('/{dokumentasi}', [DokumentasiController::class, 'update'])->name('update');
        Route::delete('/{dokumentasi}', [DokumentasiController::class, 'destroy'])->name('destroy');
    });

    // Pengguna — Owner only
    Route::resource('pengguna', UserController::class)->except(['show']);

    // Notifikasi (data dari aktivitas yang sudah ada, tanpa tabel khusus)
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::post('/{id}/baca', [NotifikasiController::class, 'baca'])->name('baca');
        Route::post('/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('baca-semua');
    });


});
