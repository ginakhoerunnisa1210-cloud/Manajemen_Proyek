{{--
    SIDEBAR TUNGGAL — dipakai di semua halaman lewat @include, TIDAK diduplikasi.
    Menu digabung dari seluruh varian sidebar yang ditemukan di 21 screen Stitch
    (PROYEK KITA / CONSTRUCTA / dashboard_utama / modul_*), disatukan jadi 1 struktur.
    Visibility item disesuaikan role (Tahap 8): Owner (read-only semua),
    Project Manager (Proyek, RAB, Progress), Admin (Barang, Keuangan, Absensi, Laporan Harian).
--}}
<aside class="fixed left-0 top-0 h-full w-[260px] bg-surface-container-lowest border-r border-outline-variant flex flex-col py-lg z-20 hidden md:flex">
    <div class="px-md mb-xl flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary">
            <span class="material-symbols-outlined">construction</span>
        </div>
        <div>
            <h1 class="text-headline-sm font-headline-sm text-primary">TukangAja</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Manajemen Proyek</p>
        </div>
    </div>

    <nav class="flex-1 px-2 space-y-1 overflow-y-auto">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">dashboard</span> Dashboard
        </a>

        <a href="{{ route('proyek.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('proyek.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">architecture</span> Proyek
        </a>

        @can('view-perusahaan')
        <a href="{{ route('perusahaan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('perusahaan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">apartment</span> Perusahaan / Partner
        </a>
        @endcan

        @can('access-keuangan')
        <a href="{{ route('keuangan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('keuangan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">payments</span> Keuangan
        </a>
        @endcan

        @can('access-barang')
        <a href="{{ route('barang.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('barang.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">inventory_2</span> Barang / Gudang
        </a>
        @endcan

        @can('access-absensi')
        <a href="{{ route('absensi.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('absensi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">face</span> Absensi
        </a>
        @endcan

        @can('access-laporan')
        <a href="{{ route('laporan.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('laporan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">description</span> Laporan Harian
        </a>
        @endcan

        <a href="{{ route('dokumentasi.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('dokumentasi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">photo_library</span> Dokumentasi
        </a>

        @can('manage-users')
        <a href="{{ route('pengguna.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('pengguna.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">group</span> Pengguna
        </a>
        @endcan

        @can('manage-settings')
        <a href="{{ route('settings.index') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md font-body-sm text-body-sm {{ request()->routeIs('settings.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]">settings</span> Pengaturan
        </a>
        @endcan
    </nav>

    <div class="px-md mt-auto pt-lg border-t border-outline-variant flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center font-label-caps text-label-caps">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
        <div class="flex-1 min-w-0">
            <p class="font-body-sm text-body-sm font-semibold truncate">{{ auth()->user()->name ?? 'Guest' }}</p>
            <p class="font-label-caps text-label-caps text-on-surface-variant uppercase truncate">{{ auth()->user()->role ?? '-' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-on-surface-variant hover:text-error">
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </button>
        </form>
    </div>
</aside>
