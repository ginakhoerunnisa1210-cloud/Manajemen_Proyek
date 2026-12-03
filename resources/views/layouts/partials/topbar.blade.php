<header class="sticky top-0 z-10 bg-surface-container-lowest border-b border-outline-variant px-4 py-3 flex items-center gap-3">

    {{-- Tombol toggle sidebar (desktop: collapse/expand, mobile: show/hide) --}}
    <button type="button" onclick="toggleSidebar()"
            class="flex items-center justify-center w-8 h-8 rounded-md hover:bg-surface-container-low text-on-surface-variant transition-colors shrink-0 border-0 bg-transparent cursor-pointer">
        <span class="material-symbols-outlined" style="font-size:20px">menu</span>
    </button>

    {{-- Judul halaman --}}
    <div class="flex items-center gap-2 min-w-0 flex-1">
        @hasSection('back-url')
        <a href="@yield('back-url')"
           class="shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface-container-low transition-colors"
           title="Kembali">
            <span class="material-symbols-outlined" style="font-size:20px">arrow_back</span>
        </a>
        @endif
        <h2 class="font-semibold text-base md:text-lg truncate">@yield('page-title', 'Dashboard')</h2>
    </div>

    {{-- Kanan: notifikasi + avatar --}}
    <div class="flex items-center gap-2 shrink-0">

        {{-- Notification Bell --}}
        <div class="relative" id="notif-wrapper">
            <button type="button" id="notif-btn"
                    class="relative text-on-surface-variant hover:text-on-surface p-1.5 rounded-md hover:bg-surface-container-low transition-colors">
                <span class="material-symbols-outlined">notifications</span>
                @if(($unreadNotifications ?? 0) > 0)
                    <span id="notif-badge"
                          class="absolute -top-1 -right-1 w-4 h-4 bg-error text-white text-[10px] rounded-full flex items-center justify-center font-bold">
                        {{ min($unreadNotifications, 99) }}
                    </span>
                @endif
            </button>

            {{-- Dropdown notifikasi --}}
            <div id="notif-dropdown"
                 class="hidden absolute right-0 top-full mt-2 w-[calc(100vw-2rem)] sm:w-80 max-w-sm bg-white border border-outline-variant rounded-xl shadow-xl z-50 overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-outline-variant">
                    <span class="font-semibold text-sm">Notifikasi</span>
                    <button type="button" id="notif-baca-semua" class="text-xs text-primary hover:underline">
                        Tandai semua dibaca
                    </button>
                </div>
                <div id="notif-list" class="max-h-80 overflow-y-auto divide-y divide-outline-variant">
                    <p class="px-4 py-6 text-sm text-on-surface-variant text-center">Memuat...</p>
                </div>
                <div class="px-4 py-2.5 border-t border-outline-variant text-center">
                    <span class="text-xs text-on-surface-variant">Menampilkan 15 aktivitas terakhir</span>
                </div>
            </div>
        </div>

        {{-- Avatar --}}
        <div class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
    </div>

</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var notifBtn      = document.getElementById('notif-btn');
    var notifDropdown = document.getElementById('notif-dropdown');
    var notifList     = document.getElementById('notif-list');
    var notifBadge    = document.getElementById('notif-badge');
    var bacaSemua     = document.getElementById('notif-baca-semua');

    if (!notifBtn) return;

    function iconColor(jenis) {
        var map = { laporan: '#1a73e8', keuangan: '#2e7d32', barang: '#f57c00', absensi: '#6a1b9a' };
        return map[jenis] || '#555';
    }

    function timeAgo(dateStr) {
        var diff = Math.floor((Date.now() - new Date(dateStr)) / 1000);
        if (diff < 60)    return diff + 'd lalu';
        if (diff < 3600)  return Math.floor(diff / 60) + 'm lalu';
        if (diff < 86400) return Math.floor(diff / 3600) + 'j lalu';
        return Math.floor(diff / 86400) + ' hari lalu';
    }

    function loadNotif() {
        fetch('{{ route("notifikasi.index") }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (notifBadge) {
                    notifBadge.textContent = data.unread > 0 ? Math.min(data.unread, 99) : '';
                    notifBadge.style.display = data.unread > 0 ? 'flex' : 'none';
                }
                if (!data.items || data.items.length === 0) {
                    notifList.innerHTML = '<p class="px-4 py-6 text-sm text-center" style="color:#888">Belum ada notifikasi</p>';
                    return;
                }
                notifList.innerHTML = data.items.map(function (n) {
                    var unreadStyle = n.dibaca_at ? '' : 'background:#f0f7ff;';
                    var dot = n.dibaca_at ? '' : '<span style="width:7px;height:7px;border-radius:50%;background:#1a73e8;flex-shrink:0;margin-top:5px"></span>';
                    return '<a href="' + (n.url || '#') + '" '
                        + 'onclick="markRead(event,' + JSON.stringify(n.id) + ',\'' + (n.url || '') + '\')" '
                        + 'style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;text-decoration:none;color:inherit;' + unreadStyle + '">'
                        + '<span class="material-symbols-outlined" style="font-size:18px;color:' + iconColor(n.jenis) + ';flex-shrink:0;margin-top:1px">' + (n.icon || 'notifications') + '</span>'
                        + '<div style="flex:1;min-width:0">'
                        + '<p style="font-size:13px;font-weight:600;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">' + n.judul + '</p>'
                        + '<p style="font-size:12px;color:#666;margin:2px 0 0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">' + (n.pesan || '') + '</p>'
                        + '<p style="font-size:11px;color:#999;margin:3px 0 0">' + timeAgo(n.created_at) + '</p>'
                        + '</div>' + dot + '</a>';
                }).join('');
            })
            .catch(function () {
                notifList.innerHTML = '<p class="px-4 py-6 text-sm text-center" style="color:#888">Gagal memuat notifikasi</p>';
            });
    }

    window.markRead = function (e, id, url) {
        e.preventDefault();
        fetch('/notifikasi/' + id + '/baca', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(function () {
            if (url) window.location.href = url;
            else loadNotif();
        });
    };

    notifBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var hidden = notifDropdown.classList.toggle('hidden');
        if (!hidden) loadNotif();
    });

    document.addEventListener('click', function (e) {
        var wrapper = document.getElementById('notif-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            notifDropdown.classList.add('hidden');
        }
    });

    if (bacaSemua) {
        bacaSemua.addEventListener('click', function () {
            fetch('{{ route("notifikasi.baca-semua") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(function () { loadNotif(); });
        });
    }

    // Auto-refresh badge tiap 60 detik
    setInterval(function () {
        fetch('{{ route("notifikasi.index") }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (notifBadge) {
                    notifBadge.textContent = data.unread > 0 ? Math.min(data.unread, 99) : '';
                    notifBadge.style.display = data.unread > 0 ? 'flex' : 'none';
                }
            }).catch(function () {});
    }, 60000);
});
</script>
