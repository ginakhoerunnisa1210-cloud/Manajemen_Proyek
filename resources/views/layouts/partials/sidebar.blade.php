{{-- SIDEBAR — fixed desktop, drawer mobile --}}

{{-- Desktop sidebar (md ke atas): sticky, collapse via klik logo --}}
<aside id="desktop-sidebar"
       class="hidden md:flex flex-col shrink-0 h-screen sticky top-0 bg-surface-container-lowest border-r border-outline-variant z-20 overflow-hidden"
       style="width:260px; transition: width 0.25s ease;">

    {{-- Logo — klik untuk collapse --}}
    <button type="button" onclick="collapseDesktopSidebar()"
            class="flex items-center gap-3 px-3 h-[57px] shrink-0 w-full text-left hover:bg-surface-container-low transition-colors"
            title="Tutup sidebar">
        <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary shrink-0">
            <span class="material-symbols-outlined text-[20px]">construction</span>
        </div>
        <div class="sidebar-label overflow-hidden" style="transition: opacity 0.2s ease;">
            <p class="text-sm font-bold text-primary leading-tight whitespace-nowrap">TukangAja</p>
            <p class="text-xs text-on-surface-variant whitespace-nowrap">Manajemen Proyek</p>
        </div>
    </button>

    {{-- Nav --}}
    <nav class="flex-1 px-2 py-3 space-y-0.5 overflow-y-auto">

        <a href="{{ route('dashboard') }}" title="Dashboard"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">dashboard</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Dashboard</span>
        </a>

        <a href="{{ route('proyek.index') }}" title="Proyek"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('proyek.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">architecture</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Proyek</span>
        </a>

        @can('view-perusahaan')
        <a href="{{ route('perusahaan.index') }}" title="Perusahaan / Partner"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('perusahaan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">apartment</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Perusahaan / Partner</span>
        </a>
        @endcan

        @can('access-keuangan')
        <a href="{{ route('keuangan.index') }}" title="Keuangan"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('keuangan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">payments</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Keuangan</span>
        </a>
        @endcan

        @can('access-barang')
        <a href="{{ route('barang.index') }}" title="Barang / Gudang"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('barang.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">inventory_2</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Barang / Gudang</span>
        </a>
        @endcan

        @can('access-absensi')
        <a href="{{ route('absensi.index') }}" title="Absensi"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('absensi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">face</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Absensi</span>
        </a>
        @endcan

        @can('access-laporan')
        <a href="{{ route('laporan.index') }}" title="Laporan Harian"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('laporan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">description</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Laporan Harian</span>
        </a>
        @endcan

        <a href="{{ route('dokumentasi.index') }}" title="Dokumentasi"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('dokumentasi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">photo_library</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Dokumentasi</span>
        </a>

        @can('manage-users')
        <a href="{{ route('pengguna.index') }}" title="Pengguna"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('pengguna.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">group</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Pengguna</span>
        </a>
        @endcan

        @can('manage-settings')
        <a href="{{ route('settings.index') }}" title="Pengaturan"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('settings.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">settings</span>
            <span class="sidebar-label overflow-hidden whitespace-nowrap" style="transition:opacity 0.2s ease;">Pengaturan</span>
        </a>
        @endcan

    </nav>

    {{-- User + Logout --}}
    <div class="flex items-center gap-3 px-3 py-3 border-t border-outline-variant shrink-0">
        <div class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold shrink-0">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
        <div class="sidebar-label flex-1 min-w-0 overflow-hidden" style="transition:opacity 0.2s ease;">
            <p class="text-sm font-semibold truncate whitespace-nowrap">{{ auth()->user()->name ?? 'Guest' }}</p>
            <p class="text-xs text-on-surface-variant uppercase truncate whitespace-nowrap">{{ auth()->user()->role ?? '-' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="sidebar-label shrink-0" style="transition:opacity 0.2s ease;">
            @csrf
            <button type="submit" class="text-on-surface-variant hover:text-error transition-colors" title="Logout">
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </button>
        </form>
    </div>

</aside>

{{-- Mobile: overlay + drawer --}}
<div id="mobile-sidebar-overlay"
     class="fixed inset-0 bg-black/40 z-30 hidden"
     onclick="closeMobileSidebar()"></div>

<aside id="mobile-sidebar"
       class="fixed left-0 top-0 h-full w-[260px] bg-surface-container-lowest border-r border-outline-variant flex flex-col z-40 md:hidden"
       style="transform: translateX(-100%); transition: transform 0.25s ease;">

    <div class="flex items-center gap-3 px-3 h-[57px] border-b border-outline-variant shrink-0">
        <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary shrink-0">
            <span class="material-symbols-outlined text-[20px]">construction</span>
        </div>
        <div>
            <p class="text-sm font-bold text-primary leading-tight">TukangAja</p>
            <p class="text-xs text-on-surface-variant">Manajemen Proyek</p>
        </div>
    </div>

    <nav class="flex-1 px-2 py-3 space-y-0.5 overflow-y-auto">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('dashboard') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">dashboard</span> Dashboard
        </a>

        <a href="{{ route('proyek.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('proyek.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">architecture</span> Proyek
        </a>

        @can('view-perusahaan')
        <a href="{{ route('perusahaan.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('perusahaan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">apartment</span> Perusahaan / Partner
        </a>
        @endcan

        @can('access-keuangan')
        <a href="{{ route('keuangan.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('keuangan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">payments</span> Keuangan
        </a>
        @endcan

        @can('access-barang')
        <a href="{{ route('barang.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('barang.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">inventory_2</span> Barang / Gudang
        </a>
        @endcan

        @can('access-absensi')
        <a href="{{ route('absensi.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('absensi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">face</span> Absensi
        </a>
        @endcan

        @can('access-laporan')
        <a href="{{ route('laporan.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('laporan.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">description</span> Laporan Harian
        </a>
        @endcan

        <a href="{{ route('dokumentasi.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('dokumentasi.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">photo_library</span> Dokumentasi
        </a>

        @can('manage-users')
        <a href="{{ route('pengguna.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('pengguna.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">group</span> Pengguna
        </a>
        @endcan

        @can('manage-settings')
        <a href="{{ route('settings.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                  {{ request()->routeIs('settings.*') ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">settings</span> Pengaturan
        </a>
        @endcan

    </nav>

    <div class="flex items-center gap-3 px-3 py-3 border-t border-outline-variant shrink-0">
        <div class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold shrink-0">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold truncate">{{ auth()->user()->name ?? 'Guest' }}</p>
            <p class="text-xs text-on-surface-variant uppercase truncate">{{ auth()->user()->role ?? '-' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-on-surface-variant hover:text-error" title="Logout">
                <span class="material-symbols-outlined text-[20px]">logout</span>
            </button>
        </form>
    </div>

</aside>

<script>
(function () {
    var sidebar  = document.getElementById('desktop-sidebar');
    var labels   = sidebar ? sidebar.querySelectorAll('.sidebar-label') : [];

    function setCollapsed(collapsed, animate) {
        if (!sidebar) return;
        if (!animate) {
            sidebar.style.transition = 'none';
            requestAnimationFrame(function () {
                sidebar.style.transition = 'width 0.25s ease';
            });
        }
        sidebar.style.width = collapsed ? '64px' : '260px';
        labels.forEach(function (el) {
            el.style.opacity    = collapsed ? '0' : '1';
            el.style.width      = collapsed ? '0' : '';
            el.style.overflow   = 'hidden';
        });
        localStorage.setItem('sidebarCollapsed', collapsed ? 'true' : 'false');
    }

    // Apply saved state on load (without animation)
    if (sidebar) {
        var saved = localStorage.getItem('sidebarCollapsed') === 'true';
        setCollapsed(saved, false);
    }

    // Klik logo → collapse
    window.collapseDesktopSidebar = function () {
        setCollapsed(true, true);
    };

    // Hamburger di topbar
    window.toggleSidebar = function () {
        if (window.innerWidth < 768) {
            // Mobile: drawer
            var mob     = document.getElementById('mobile-sidebar');
            var overlay = document.getElementById('mobile-sidebar-overlay');
            if (!mob) return;
            var isOpen = mob.style.transform === 'translateX(0px)' || mob.style.transform === 'translateX(0)';
            mob.style.transform   = isOpen ? 'translateX(-100%)' : 'translateX(0)';
            overlay.style.display = isOpen ? 'none' : 'block';
        } else {
            // Desktop: expand (atau toggle kalau sudah expanded)
            var collapsed = sidebar.style.width === '64px';
            setCollapsed(!collapsed, true);
        }
    };

    window.closeMobileSidebar = function () {
        var mob     = document.getElementById('mobile-sidebar');
        var overlay = document.getElementById('mobile-sidebar-overlay');
        if (mob) mob.style.transform = 'translateX(-100%)';
        if (overlay) overlay.style.display = 'none';
    };
})();
</script>
