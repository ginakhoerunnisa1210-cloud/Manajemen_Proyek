@extends('layouts.app')

@section('title', 'Modul Absensi')
@section('page-title', 'Absensi')

@section('content')

{{-- ── Summary Cards ─────────────────────────────────────────── --}}
<section class="mb-grid-gutter grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-surface-container-lowest border border-surface-variant p-6 transition-all hover:border-primary">
        <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">HADIR</p>
        <div class="flex items-baseline gap-2">
            <span class="font-stat-number text-stat-number">{{ $hadirCount }}</span>
            <span class="text-green-600 text-sm font-bold flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">trending_up</span> {{ $persenHadir }}%
            </span>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-6 transition-all hover:border-primary">
        <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">SAKIT</p>
        <div class="flex items-baseline gap-2">
            <span class="font-stat-number text-stat-number">{{ $sakitCount }}</span>
            <span class="text-on-surface-variant text-sm">Orang</span>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-6 transition-all hover:border-primary">
        <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">IZIN</p>
        <div class="flex items-baseline gap-2">
            <span class="font-stat-number text-stat-number">{{ $izinCount }}</span>
            <span class="text-on-surface-variant text-sm">Orang</span>
        </div>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-6 transition-all hover:border-primary">
        <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">ALPA</p>
        <div class="flex items-baseline gap-2">
            <span class="font-stat-number text-stat-number">{{ $alphaCount }}</span>
            <span class="text-on-surface-variant text-sm">Waspada</span>
        </div>
    </div>
</section>

{{-- ── Filter Tanggal + Tombol Rekap & Export ──────────────────── --}}
<div class="mb-4 flex flex-wrap items-center gap-3">
    <form method="GET" class="flex items-center gap-2">
        <input type="hidden" name="proyek_id" value="{{ $proyekId }}"/>
        <input type="date" name="tanggal" value="{{ $tanggal }}"
               onchange="this.form.submit()"
               class="border border-outline-variant rounded px-3 py-2 text-sm"/>
    </form>

    <a href="{{ route('absensi.rekap') }}"
       class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded hover:bg-surface-container-low transition-colors text-sm font-bold">
        <span class="material-symbols-outlined text-sm">bar_chart</span> REKAP BULANAN
    </a>

    {{-- Export dengan pilih proyek & bulan --}}
    <div class="relative">
        <button type="button"
                onclick="document.getElementById('export-panel').classList.toggle('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded hover:bg-surface-container-low transition-colors text-sm font-bold">
            <span class="material-symbols-outlined text-sm">download</span> EXPORT
            <span class="material-symbols-outlined text-[16px]">expand_more</span>
        </button>

        <div id="export-panel"
             class="hidden absolute left-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg p-4 min-w-[260px]">
            {{-- Filter bulan & proyek --}}
            <div class="space-y-3 mb-4">
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1 uppercase">Bulan</label>
                    <input type="month" id="export-bulan"
                           value="{{ now()->format('Y-m') }}"
                           class="w-full px-3 py-2 border border-outline-variant rounded text-sm"/>
                </div>
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1 uppercase">Proyek</label>
                    <select id="export-proyek" class="w-full px-3 py-2 border border-outline-variant rounded text-sm">
                        <option value="">Semua Proyek</option>
                        @foreach($proyeks as $p)
                            <option value="{{ $p->id }}" {{ $proyekId == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            {{-- Tombol download --}}
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="downloadAbsensi('{{ route('absensi.export') }}')"
                        class="inline-flex items-center justify-center gap-1 px-3 py-2 border border-outline-variant rounded text-sm font-bold hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel
                </button>
                <button type="button" onclick="downloadAbsensi('{{ route('absensi.export-pdf') }}')"
                        class="inline-flex items-center justify-center gap-1 px-3 py-2 bg-red-600 text-white rounded text-sm font-bold hover:bg-red-700 transition-colors">
                    <span class="material-symbols-outlined text-sm">picture_as_pdf</span> PDF
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function downloadAbsensi(baseUrl) {
    const bulan   = document.getElementById('export-bulan').value;
    const proyek  = document.getElementById('export-proyek').value;
    const params  = new URLSearchParams();
    if (bulan)  params.set('bulan', bulan);
    if (proyek) params.set('proyek_id', proyek);
    window.location = baseUrl + (params.toString() ? '?' + params.toString() : '');
    document.getElementById('export-panel').classList.add('hidden');
}
// Tutup export panel kalau klik di luar
document.addEventListener('click', function(e) {
    const panel = document.getElementById('export-panel');
    if (!panel) return;
    if (!e.target.closest('.relative')) panel.classList.add('hidden');
});
</script>

{{-- ── Filter Proyek (chip/pill) ───────────────────────────────── --}}
<div class="mb-6 flex flex-wrap items-center gap-2">
    <span class="text-sm text-on-surface-variant font-semibold mr-1">Proyek:</span>

    {{-- Chip: Semua --}}
    <a href="{{ route('absensi.index', ['tanggal' => $tanggal]) }}"
       class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors
              {{ !$proyekId ? 'bg-primary text-white border-primary' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
        Semua
    </a>

    {{-- Chip: Pilih Proyek --}}
    <div class="relative">
        <button onclick="document.getElementById('dropdown-proyek').classList.toggle('hidden')"
                class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors flex items-center gap-1
                       {{ $proyekId ? 'bg-primary text-white border-primary' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container-low' }}">
            {{ $proyekId ? $proyeks->firstWhere('id', $proyekId)?->nama : 'Pilih Proyek' }}
            <span class="material-symbols-outlined text-[16px]">expand_more</span>
        </button>

        {{-- Dropdown daftar proyek --}}
        <div id="dropdown-proyek" class="hidden absolute left-0 top-full mt-1 z-20 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[200px] py-1">
            @foreach($proyeks as $p)
            <a href="{{ route('absensi.index', ['tanggal' => $tanggal, 'proyek_id' => $p->id]) }}"
               class="block px-4 py-2 text-sm hover:bg-surface-container-low transition-colors
                      {{ $proyekId == $p->id ? 'font-bold text-primary' : 'text-on-surface' }}">
                {{ $p->nama }}
            </a>
            @endforeach
        </div>
    </div>
</div>

<script>
// Tutup dropdown kalau klik di luar
document.addEventListener('click', function(e) {
    const dd = document.getElementById('dropdown-proyek');
    if (!dd) return;
    if (!e.target.closest('.relative')) dd.classList.add('hidden');
});
</script>

{{-- ── Bento Grid: Aksi + Statistik ────────────────────────────── --}}
<div class="bento-grid mb-grid-gutter">

    {{-- Left Panel --}}
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-6">

        @can('manage-absensi')
        <div class="bg-primary text-on-primary p-8 flex flex-col justify-between h-[320px] relative overflow-hidden group">
            <div class="relative z-10">
                <h3 class="font-headline-md text-headline-md mb-2">Absensi Wajah</h3>
                <p class="font-body-sm text-body-sm opacity-80 max-w-[200px]">
                    Kenali wajah pekerja otomatis lewat kamera. Foto bukti tersimpan otomatis.
                </p>
            </div>
            <div class="relative z-10 flex flex-col gap-2">
                @if($proyekId)
                <a href="{{ route('absensi.scan', ['proyek_id' => $proyekId]) }}"
                   class="w-fit bg-white text-black px-6 py-3 font-bold hover:bg-white/90 transition-colors">
                    MULAI SCAN
                </a>
                @else
                <p class="text-white/70 text-sm mb-1">Pilih proyek terlebih dahulu untuk memulai scan.</p>
                <button type="button" disabled
                        class="w-fit bg-white/40 text-white/60 px-6 py-3 font-bold cursor-not-allowed">
                    MULAI SCAN
                </button>
                @endif
                <a href="{{ route('pekerja.index') }}"
                   class="w-fit text-xs underline opacity-90 hover:opacity-100">
                    Kelola Data Pekerja &amp; Wajah
                </a>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform duration-700">
                <span class="material-symbols-outlined text-[200px]" style="font-variation-settings:'wght' 100">face</span>
            </div>
        </div>
        @else
        <div class="bg-primary text-on-primary p-8 flex flex-col justify-between h-[320px] relative overflow-hidden opacity-70">
            <div class="relative z-10">
                <h3 class="font-headline-md text-headline-md mb-2">Absensi Wajah</h3>
                <p class="font-body-sm text-body-sm opacity-80 max-w-[200px]">Hanya Admin yang dapat menjalankan absensi wajah.</p>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-10">
                <span class="material-symbols-outlined text-[200px]" style="font-variation-settings:'wght' 100">face</span>
            </div>
        </div>
        @endcan

        @can('manage-absensi')
        <div class="bg-surface-container-lowest border border-surface-variant p-6 flex flex-col gap-4">
            <h3 class="font-headline-sm text-headline-sm">Input Manual</h3>
            @if($proyekId)
            <button class="w-full flex justify-between items-center px-4 py-3 border border-surface-variant
                           hover:bg-surface-container-low transition-colors group"
                    onclick="document.getElementById('form-catat-absensi').classList.toggle('hidden')">
                <span class="font-body-lg text-body-lg">Catat Kehadiran</span>
                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </button>
            @else
            <p class="text-sm text-on-surface-variant">Pilih proyek di atas untuk mengaktifkan input manual.</p>
            <button type="button" disabled
                    class="w-full flex justify-between items-center px-4 py-3 border border-surface-variant opacity-40 cursor-not-allowed">
                <span class="font-body-lg text-body-lg">Catat Kehadiran</span>
                <span class="material-symbols-outlined">arrow_forward</span>
            </button>
            @endif
        </div>
        @endcan

    </div>{{-- /Left --}}

    {{-- Form Input Manual (full-width, tersembunyi by default) --}}
    @can('manage-absensi')
    @if($proyekId)
    <div id="form-catat-absensi" class="hidden col-span-12 bg-surface-container-lowest border border-surface-variant p-6">
        <h4 class="font-headline-sm text-headline-sm mb-4">Catat Kehadiran Manual
            <span class="text-sm font-normal text-on-surface-variant ml-2">— {{ $proyeks->firstWhere('id', $proyekId)?->nama }}</span>
        </h4>
        <form method="POST" action="{{ route('absensi.store') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf

            {{-- Alert duplikat absensi --}}
            @if(session('error_absensi_dobel'))
            <div class="md:col-span-3 flex items-start gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                <span class="material-symbols-outlined text-red-500 flex-shrink-0">error</span>
                <p class="text-sm font-medium">{{ session('error_absensi_dobel') }}</p>
            </div>
            @endif

            {{-- Pekerja (difilter berdasar proyek yang dipilih) --}}
            <x-form-group name="pekerja_id" label="Nama Pekerja" class="md:col-span-2">
                <select name="pekerja_id"
                        class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                        required>
                    <option value="">Pilih pekerja…</option>
                    @foreach($pekerjas->where('proyek_id', $proyekId) as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                    @if($pekerjas->where('proyek_id', $proyekId)->isEmpty())
                        <option value="" disabled>Tidak ada pekerja di proyek ini</option>
                    @endif
                </select>
            </x-form-group>

            {{-- Status --}}
            <x-form-group name="status" label="Status">
                <select name="status"
                        id="status-select"
                        class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                        required
                        onchange="toggleKeterangan(this.value)">
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha</option>
                </select>
            </x-form-group>

            {{-- Jam masuk / keluar (tampil hanya kalau hadir) --}}
            <div id="jam-fields" class="md:col-span-3 grid grid-cols-2 gap-4">
                <x-form-group name="jam_masuk" label="Jam Masuk">
                    <input type="time" name="jam_masuk"
                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
                <x-form-group name="jam_keluar" label="Jam Keluar">
                    <input type="time" name="jam_keluar"
                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            </div>

            {{-- Keterangan (izin/sakit/alpha) --}}
            <div id="field-keterangan" class="md:col-span-3 hidden">
                <x-form-group name="keterangan" label="Keterangan (alasan)">
                    <input type="text" name="keterangan" maxlength="500"
                           placeholder="Contoh: sakit demam, izin acara keluarga…"
                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            </div>

            <input type="hidden" name="tanggal" value="{{ $tanggal }}"/>
            <input type="hidden" name="latitude" id="manual-lat"/>
            <input type="hidden" name="longitude" id="manual-lng"/>

            <div class="md:col-span-3 flex justify-end">
                <x-button type="submit">Simpan Absensi</x-button>
            </div>
        </form>
    </div>
    @endif
    @endcan

    {{-- Right Panel: Statistik (placeholder chart tetap) --}}
    <div class="col-span-12 lg:col-span-8 bg-surface-container-lowest border border-surface-variant p-8 relative">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h3 class="font-headline-md text-headline-md">Statistik Kehadiran</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Data hari ini — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>
        {{-- Donut sederhana via CSS --}}
        <div class="flex flex-wrap gap-6 items-center justify-center h-40">
            @php
                $total = max(1, $totalPekerja);
                $bars  = [
                    ['label' => 'Hadir',  'count' => $hadirCount,  'color' => 'bg-green-500'],
                    ['label' => 'Sakit',  'count' => $sakitCount,  'color' => 'bg-amber-400'],
                    ['label' => 'Izin',   'count' => $izinCount,   'color' => 'bg-blue-400'],
                    ['label' => 'Alpha',  'count' => $alphaCount,  'color' => 'bg-red-400'],
                ];
            @endphp
            @foreach($bars as $bar)
            <div class="flex flex-col items-center gap-2 w-16">
                <div class="relative w-16 h-28 flex items-end">
                    <div class="w-full {{ $bar['color'] }} rounded-t-sm transition-all"
                         style="height: {{ $total > 0 ? round($bar['count']/$total*100) : 0 }}%"></div>
                </div>
                <span class="text-xs font-bold text-on-surface-variant">{{ $bar['label'] }}</span>
                <span class="text-sm font-bold">{{ $bar['count'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

</div>{{-- /bento-grid --}}

{{-- ── Tabel Riwayat Kehadiran ──────────────────────────────────── --}}
<section class="bg-surface-container-lowest border border-surface-variant">
    <div class="p-6 border-b border-surface-variant flex flex-col md:flex-row justify-between items-center gap-4">
        <h3 class="font-headline-sm text-headline-sm">
            Riwayat Kehadiran — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
        </h3>
        <div class="flex items-center gap-2 w-full md:w-auto">
            <div class="relative flex-1 md:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input id="tbl-search"
                       class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none focus:ring-1 focus:ring-primary text-body-sm"
                       placeholder="Cari nama…"
                       type="text"
                       oninput="filterTable(this.value)"/>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left" id="absensi-table">
            <thead class="bg-surface-container-low">
                <tr>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">NO.</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">FOTO</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">NAMA</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">POSISI</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">JAM MASUK</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">JAM KELUAR</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">LEMBUR</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">STATUS</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant">KETERANGAN</th>
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant text-center">METODE</th>
                    @can('manage-absensi')
                    <th class="px-4 py-3 font-label-caps text-label-caps text-on-surface-variant text-center">AKSI</th>
                    @endcan
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container-low" id="absensi-tbody">
            @forelse($absensis as $a)
                <tr class="hover:bg-surface-container-lowest/50 transition-colors" data-nama="{{ strtolower($a->nama_pekerja) }}">
                    <td class="px-4 py-3 text-center text-sm">{{ $loop->iteration }}</td>

                    {{-- Foto snapshot --}}
                    <td class="px-4 py-3">
                        @if($a->foto_snapshot)
                            <button type="button"
                                    onclick="showPhoto('{{ asset('storage/' . $a->foto_snapshot) }}', '{{ addslashes($a->nama_pekerja) }}')"
                                    class="block w-10 h-10 rounded-full overflow-hidden border-2 border-purple-300 hover:border-purple-500 transition-colors"
                                    title="Lihat foto absensi">
                                <img src="{{ asset('storage/' . $a->foto_snapshot) }}"
                                     alt="Foto {{ $a->nama_pekerja }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.closest('button').style.display='none'; this.closest('button').nextElementSibling?.classList.remove('hidden')"/>
                            </button>
                            <div class="hidden w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-bold text-xs text-on-surface-variant">
                                {{ strtoupper(substr($a->nama_pekerja, 0, 2)) }}
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-bold text-xs text-on-surface-variant">
                                {{ strtoupper(substr($a->nama_pekerja, 0, 2)) }}
                            </div>
                        @endif
                    </td>

                    <td class="px-4 py-3 font-body-lg text-body-lg">{{ $a->nama_pekerja }}</td>
                    <td class="px-4 py-3 font-body-sm text-body-sm">{{ $a->peran ?? '-' }}</td>
                    <td class="px-4 py-3 font-body-sm text-body-sm">{{ $a->jam_masuk ?? '-' }}</td>
                    <td class="px-4 py-3 font-body-sm text-body-sm">{{ $a->jam_keluar ?? '-' }}</td>

                    {{-- Lembur --}}
                    <td class="px-4 py-3 text-sm">
                        @if($a->menit_lembur > 0)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-orange-50 text-orange-700 text-[10px] font-bold rounded">
                                <span class="material-symbols-outlined text-[12px]">schedule</span>
                                {{ $a->lembur_label }}
                            </span>
                        @else
                            <span class="text-on-surface-variant">-</span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-3">
                        @php
                        $statusMap = [
                            'hadir' => 'bg-green-50 text-green-700',
                            'izin'  => 'bg-blue-50 text-blue-700',
                            'sakit' => 'bg-amber-50 text-amber-700',
                            'alpha' => 'bg-red-50 text-red-700',
                        ];
                        @endphp
                        <span class="px-2 py-1 {{ $statusMap[$a->status] ?? 'bg-gray-50 text-gray-700' }}
                                     text-[10px] font-bold tracking-wider rounded-sm uppercase">
                            {{ $a->status }}
                        </span>
                    </td>

                    {{-- Keterangan --}}
                    <td class="px-4 py-3 font-body-sm text-body-sm text-on-surface-variant max-w-[180px] truncate"
                        title="{{ $a->keterangan }}">
                        {{ $a->keterangan ?? '-' }}
                    </td>

                    {{-- Metode --}}
                    <td class="px-4 py-3 text-center">
                        @if($a->metode === 'face_recognition')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-purple-50 text-purple-700 text-[10px] font-bold rounded uppercase">
                                <span class="material-symbols-outlined text-[12px]">face</span> Wajah
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded uppercase">
                                Manual
                            </span>
                        @endif
                    </td>

                    @can('manage-absensi')
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-1.5">
                            {{-- Absen Pulang --}}
                            @if($a->status === 'hadir' && !$a->jam_keluar)
                            <form method="POST" action="{{ route('absensi.checkout', $a) }}">
                                @csrf
                                <button class="px-2 py-1 text-xs bg-primary text-white rounded whitespace-nowrap">
                                    Absen Pulang
                                </button>
                            </form>
                            @endif
                            {{-- Edit --}}
                            <a href="{{ route('absensi.edit', $a) }}"
                               class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            {{-- Hapus --}}
                            <form method="POST" action="{{ route('absensi.destroy', $a) }}"
                                  onsubmit="return confirm('Hapus data absensi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
                                    <span class="material-symbols-outlined text-[18px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="px-6 py-10 text-center text-on-surface-variant">
                        Belum ada data absensi untuk tanggal ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-surface-variant flex justify-between items-center">
        <p class="font-body-sm text-body-sm text-on-surface-variant">
            Menampilkan {{ $totalPekerja }} data absensi —
            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
        </p>
    </div>
</section>

{{-- ── Modal Foto Snapshot ──────────────────────────────────────── --}}
<div id="photo-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70"
     onclick="closePhotoModal()">
    <div class="relative bg-white rounded-lg overflow-hidden shadow-2xl max-w-sm w-full mx-4"
         onclick="event.stopPropagation()">
        <div class="flex justify-between items-center px-4 py-3 border-b">
            <p id="photo-modal-name" class="font-bold text-sm"></p>
            <button onclick="closePhotoModal()" class="text-gray-500 hover:text-gray-800">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <img id="photo-modal-img" src="" alt="Foto Absensi"
             class="w-full object-contain max-h-[70vh]"/>
        <div class="px-4 py-2 text-xs text-gray-500 text-center">Foto saat absensi wajah</div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Filter tabel ──────────────────────────────────────────────────
function filterTable(q) {
    const rows = document.querySelectorAll('#absensi-tbody tr[data-nama]');
    rows.forEach(row => {
        row.style.display = row.dataset.nama.includes(q.toLowerCase()) ? '' : 'none';
    });
}

// ── Toggle keterangan berdasar status ────────────────────────────
function toggleKeterangan(val) {
    const field   = document.getElementById('field-keterangan');
    const jamFlds = document.getElementById('jam-fields');
    const needKet = ['izin', 'sakit', 'alpha'].includes(val);
    field.classList.toggle('hidden', !needKet);
    jamFlds.classList.toggle('hidden', val !== 'hadir');
}
// init
toggleKeterangan(document.getElementById('status-select')?.value ?? 'hadir');

// ── Foto modal ────────────────────────────────────────────────────
function showPhoto(url, nama) {
    document.getElementById('photo-modal-img').src  = url;
    document.getElementById('photo-modal-name').textContent = nama;
    const modal = document.getElementById('photo-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function closePhotoModal() {
    const modal = document.getElementById('photo-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closePhotoModal(); });

// ── Auto-buka form manual jika ada error duplikat ─────────────────
@if(session('error_absensi_dobel'))
(function() {
    const form = document.getElementById('form-catat-absensi');
    if (form) form.classList.remove('hidden');
})();
@endif

// ── Capture GPS for manual absensi ───────────────────────────────
if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
        function(pos) {
            document.getElementById('manual-lat').value = pos.coords.latitude;
            document.getElementById('manual-lng').value = pos.coords.longitude;
        },
        function() { /* GPS opsional, abaikan jika gagal */ },
        { timeout: 5000 }
    );
}
</script>
@endpush
