<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Definisi hak akses per role.
     *
     * OWNER            -> CRUD: Proyek, Perusahaan/Partner. Selain itu READ-ONLY
     *                     (RAB, Progress, Kurva S, Laporan, Keuangan, Absensi, Barang, Dokumentasi).
     * PROJECT MANAGER  -> CRUD: Proyek, Perusahaan/Partner, RAB, Monitoring Progress (sumber Kurva S).
     *                     Tidak punya akses CRUD Keuangan/Absensi/Laporan (tanggung jawab Admin).
     * ADMIN            -> CRUD: Laporan Harian, Keuangan (+ upload/OCR nota), Absensi (+ face recognition).
     *
     * PENTING: setiap otorisasi didefinisikan di sini dan dipanggil via $this->authorize(...)
     * di controller (BUKAN hanya disembunyikan di frontend/Blade @can), supaya Owner/PM/Admin
     * tidak bisa menjalankan action CRUD yang bukan haknya lewat request manual sekalipun.
     *
     * Pola penamaan:
     *   access-X / view-X  = boleh MELIHAT modul X (index/show)
     *   manage-X           = boleh CRUD (create/update/delete) modul X
     */
    public function boot(): void
    {
        // --- Proyek: Owner & Project Manager sama-sama CRUD (Tahap 12) ---
        Gate::define('manage-proyek', fn ($user) => in_array($user->role, ['owner', 'project_manager']));

        // --- RAB & Monitoring Progress: murni milik Project Manager ---
        Gate::define('manage-rab', fn ($user) => $user->role === 'project_manager');
        Gate::define('manage-progress', fn ($user) => $user->role === 'project_manager');

        // --- Export/download RAB & Kurva S: PM bisa edit, Owner & PM boleh download ---
        Gate::define('export-rab', fn ($user) => in_array($user->role, ['owner', 'project_manager']));

        // --- Perusahaan/Partner: CRUD milik Owner & Project Manager (keduanya boleh kelola klien/mitra) ---
        Gate::define('manage-perusahaan', fn ($user) => in_array($user->role, ['owner', 'project_manager']));
        Gate::define('view-perusahaan', fn ($user) => in_array($user->role, ['owner', 'project_manager']));

        // --- Keuangan: Admin CRUD penuh (termasuk upload/OCR nota), Owner read-only ---
        Gate::define('access-keuangan', fn ($user) => in_array($user->role, ['admin', 'owner', 'project_manager']));
        Gate::define('manage-keuangan', fn ($user) => $user->role === 'admin');

        // --- Barang/Gudang: Admin CRUD, Owner & Project Manager read-only ---
        Gate::define('access-barang', fn ($user) => in_array($user->role, ['admin', 'owner', 'project_manager']));
        Gate::define('manage-barang', fn ($user) => $user->role === 'admin');

        // --- Absensi: Admin CRUD (manual & face recognition), Owner & Project Manager read-only ---
        Gate::define('access-absensi', fn ($user) => in_array($user->role, ['admin', 'owner', 'project_manager']));
        Gate::define('manage-absensi', fn ($user) => $user->role === 'admin');

        // --- Laporan Harian: Admin & PM CRUD, Owner read-only ---
        Gate::define('access-laporan', fn ($user) => in_array($user->role, ['admin', 'owner', 'project_manager']));
        Gate::define('manage-laporan', fn ($user) => in_array($user->role, ['admin', 'project_manager']));

        // --- Dokumentasi: semua role boleh lihat; upload oleh Admin/PM (Owner read-only, Tahap 2) ---
        Gate::define('manage-dokumentasi', fn ($user) => in_array($user->role, ['admin', 'project_manager']));

        // --- Data Pekerja & Pendaftaran Wajah: bagian dari modul Absensi -> tanggung jawab Admin ---
        Gate::define('manage-pekerja', fn ($user) => $user->role === 'admin');

        Gate::define('manage-settings', fn ($user) => $user->role === 'owner');
        Gate::define('manage-users', fn ($user) => $user->role === 'owner');

        // Kurva S tidak punya gate sendiri: mengikuti gate 'manage-progress' (sumber datanya sama,
        // lihat ProgressController) sehingga Owner otomatis read-only dan PM yang mengelola.
    }
}
