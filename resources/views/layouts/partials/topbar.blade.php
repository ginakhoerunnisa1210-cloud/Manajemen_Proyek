<header class="sticky top-0 z-10 bg-surface-container-lowest border-b border-outline-variant px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3 md:hidden">
        <span class="material-symbols-outlined">menu</span>
        <span class="font-headline-sm text-headline-sm">TukangAja</span>
    </div>

    <div class="flex items-center gap-3">
        @hasSection('back-url')
        <a href="@yield('back-url')" class="hidden md:inline-flex items-center justify-center w-8 h-8 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors" title="Kembali">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        @endif
        <div>
            <h2 class="font-headline-sm text-headline-sm">@yield('page-title', 'Dashboard')</h2>
            @hasSection('page-subtitle')
                <p class="font-body-sm text-body-sm text-on-surface-variant">@yield('page-subtitle')</p>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-4">
        <button class="relative text-on-surface-variant hover:text-on-surface">
            <span class="material-symbols-outlined">notifications</span>
            @if(($unreadNotifications ?? 0) > 0)
                <span class="absolute -top-1 -right-1 w-4 h-4 bg-error text-white text-[10px] rounded-full flex items-center justify-center">{{ $unreadNotifications }}</span>
            @endif
        </button>
        <div class="w-9 h-9 rounded-full bg-surface-container-high hidden md:flex items-center justify-center font-label-caps text-label-caps">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
    </div>
</header>
