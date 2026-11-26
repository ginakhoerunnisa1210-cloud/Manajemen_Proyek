@extends('layouts.app')

@section('title', 'Rekap Absensi')
@section('page-title', 'Rekap Absensi')
@section('back-url', route('absensi.index'))

@section('content')

{{-- ── Filter ───────────────────────────────────────────────────── --}}
<form method="GET" class="mb-6 bg-surface-container-lowest border border-surface-variant rounded-xl p-5">
    <div class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block font-label-caps text-label-caps text-on-surface-variant mb-1">BULAN</label>
            <input type="month" name="bulan" value="{{ $bulan }}"
                   class="border border-outline-variant rounded-lg px-3 py-2 text-sm bg-surface"/>
        </div>
        <div>
            <label class="block font-label-caps text-label-caps text-on-surface-variant mb-1">PROYEK</label>
            <select name="proyek_id" class="border border-outline-variant rounded-lg px-3 py-2 text-sm min-w-[200px] bg-surface">
                <option value="">Semua Proyek</option>
                @foreach($proyeks as $p)
                    <option value="{{ $p->id }}" {{ $proyekId == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <x-button type="submit">Tampilkan</x-button>

        {{-- Export Dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button type="button" @click="open = !open" @click.outside="open = false"
                    class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors text-sm font-bold">
                <span class="material-symbols-outlined text-sm">download</span> EXPORT
                <span class="material-symbols-outlined text-[16px]">expand_more</span>
            </button>
            <div x-show="open" x-transition
                 class="absolute left-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
                <a href="{{ route('absensi.export', array_filter(['bulan' => $bulan, 'proyek_id' => $proyekId])) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
                </a>
                <a href="{{ route('absensi.export-pdf', array_filter(['bulan' => $bulan, 'proyek_id' => $proyekId])) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                    <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
                </a>
            </div>
        </div>

        <a href="{{ route('absensi.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm font-bold hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-sm">arrow_back</span> Kembali
        </a>
    </div>

    {{-- Info periode aktif --}}
    </form>

@if($rekapProyek->isEmpty() && $rekapPekerja->isEmpty())
    <div class="bg-surface-container-lowest border border-surface-variant rounded-xl p-16 text-center">
        <span class="material-symbols-outlined text-5xl text-on-surface-variant mb-4 block">event_busy</span>
        <p class="text-on-surface-variant">Tidak ada data absensi untuk periode ini.</p>
    </div>
@else

{{-- ══════════════════════════════════════════════════════════════
     TAB NAVIGATION
═══════════════════════════════════════════════════════════════ --}}
<div x-data="{ tab: 'proyek' }" class="mb-6">
    <div class="flex gap-1 border-b border-surface-variant mb-6">
        <button @click="tab = 'proyek'"
                :class="tab === 'proyek' ? 'border-b-2 border-primary text-primary' : 'text-on-surface-variant hover:text-primary'"
                class="px-5 py-2.5 text-sm font-semibold transition-colors">
            <span class="flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">business</span>
                Rekap per Proyek
            </span>
        </button>
        <button @click="tab = 'pekerja'"
                :class="tab === 'pekerja' ? 'border-b-2 border-primary text-primary' : 'text-on-surface-variant hover:text-primary'"
                class="px-5 py-2.5 text-sm font-semibold transition-colors">
            <span class="flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">group</span>
                Rekap per Pekerja
            </span>
        </button>
    </div>

    {{-- ══ TAB: REKAP PER PROYEK ══════════════════════════════════ --}}
    <div x-show="tab === 'proyek'" x-transition>
        <p class="text-sm text-on-surface-variant mb-4">
            Periode: <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</strong>
        </p>

        @forelse($rekapProyek as $rp)
        <div x-data="{ showDetail: false }" class="mb-4 bg-surface-container-lowest border border-surface-variant rounded-xl overflow-hidden">
            {{-- Card header --}}
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-base text-on-surface">{{ $rp['proyek'] }}</h3>
                    <span class="text-[10px] font-bold bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Aktif</span>
                </div>
                {{-- Stats --}}
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <p class="text-2xl font-bold text-on-surface">{{ $rp['jumlah_pekerja'] }}</p>
                        <p class="text-xs text-on-surface-variant mt-0.5">Pekerja</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-green-600">{{ $rp['hadir'] }}</p>
                        <p class="text-xs text-on-surface-variant mt-0.5">Total hadir</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-red-500">{{ $rp['alpha'] }}</p>
                        <p class="text-xs text-on-surface-variant mt-0.5">Total alpa</p>
                    </div>
                </div>

                {{-- Tombol lihat detail --}}
                <button @click="showDetail = !showDetail"
                        class="w-full py-2.5 border border-outline-variant rounded-lg text-sm font-semibold text-on-surface hover:bg-surface-container-low transition-colors flex items-center justify-center gap-2">
                    <span x-text="showDetail ? 'Tutup Detail Proyek' : 'Lihat Detail Proyek'"></span>
                    <span class="material-symbols-outlined text-sm transition-transform" :class="showDetail ? 'rotate-180' : ''">expand_more</span>
                </button>
            </div>

            {{-- Detail proyek: tabel pekerja + expand per pekerja --}}
            <div x-show="showDetail" x-transition class="border-t border-surface-variant">
                {{-- Tabel ringkasan semua pekerja di proyek ini --}}
                <div class="p-5 pb-3">
                    <p class="font-semibold text-sm mb-3">Detail Rekap — {{ $rp['proyek'] }}</p>
                    <div class="rounded-lg overflow-hidden border border-surface-variant">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-surface-container-low">
                                    <th class="px-4 py-2.5 text-left font-label-caps text-[10px] text-on-surface-variant">NAMA PEKERJA</th>
                                    <th class="px-4 py-2.5 text-center font-label-caps text-[10px] text-on-surface-variant">HADIR</th>
                                    <th class="px-4 py-2.5 text-center font-label-caps text-[10px] text-on-surface-variant">SAKIT</th>
                                    <th class="px-4 py-2.5 text-center font-label-caps text-[10px] text-on-surface-variant">IZIN</th>
                                    <th class="px-4 py-2.5 text-center font-label-caps text-[10px] text-on-surface-variant">ALPA</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-variant">
                                @foreach($rp['pekerja'] as $pk)
                                <tr class="hover:bg-surface-container-low/40 transition-colors">
                                    <td class="px-4 py-2.5">
                                        <p class="font-medium text-on-surface">{{ $pk['nama'] }}</p>
                                        <p class="text-[11px] text-on-surface-variant">{{ $pk['peran'] ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-semibold text-green-600">{{ $pk['hadir'] }}</td>
                                    <td class="px-4 py-2.5 text-center font-semibold {{ $pk['sakit'] > 0 ? 'text-amber-500' : 'text-on-surface-variant' }}">{{ $pk['sakit'] }}</td>
                                    <td class="px-4 py-2.5 text-center font-semibold {{ $pk['izin'] > 0 ? 'text-blue-500' : 'text-on-surface-variant' }}">{{ $pk['izin'] }}</td>
                                    <td class="px-4 py-2.5 text-center font-semibold {{ $pk['alpha'] > 0 ? 'text-red-500' : 'text-on-surface-variant' }}">{{ $pk['alpha'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Detail per orang (rincian harian) --}}
                <div class="p-5 pt-2 space-y-3">
                    <p class="font-semibold text-sm">Detail per Orang</p>
                    @foreach($rp['pekerja'] as $pk)
                    <div x-data="{ showHarian: false }" class="border border-surface-variant rounded-lg overflow-hidden">
                        <div class="px-4 py-3 flex items-start justify-between gap-4 cursor-pointer hover:bg-surface-container-low/50 transition-colors"
                             @click="showHarian = !showHarian">
                            <div>
                                <p class="font-semibold text-sm text-on-surface">{{ $pk['nama'] }}</p>
                                <p class="text-[11px] text-on-surface-variant">{{ $pk['peran'] ?? '-' }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('absensi.slip-gaji', [$pk['pekerja_id'], 'bulan' => $bulan]) }}"
                                   target="_blank"
                                   @click.stop
                                   class="inline-flex items-center gap-1 px-2 py-1 border border-outline-variant rounded text-[11px] hover:bg-surface-container-low transition-colors">
                                    <span class="material-symbols-outlined text-red-600" style="font-size:13px;">picture_as_pdf</span> Slip
                                </a>
                                <span class="material-symbols-outlined text-on-surface-variant text-sm transition-transform shrink-0"
                                      :class="showHarian ? 'rotate-180' : ''">expand_more</span>
                            </div>
                        </div>
                        <div x-show="showHarian" x-transition class="border-t border-surface-variant px-4 py-3 space-y-1">
                            @foreach($pk['detail_harian'] as $hari)
                            <div class="flex items-center gap-3 text-sm py-1">
                                <span @class([
                                    'w-2 h-2 rounded-full shrink-0',
                                    'bg-green-500' => $hari['status'] === 'hadir',
                                    'bg-amber-400' => $hari['status'] === 'sakit',
                                    'bg-blue-400'  => $hari['status'] === 'izin',
                                    'bg-red-400'   => $hari['status'] === 'alpha',
                                ])></span>
                                <span class="text-on-surface-variant w-52 shrink-0">{{ $hari['tanggal'] }}</span>
                                <span @class([
                                    'font-semibold capitalize',
                                    'text-green-600' => $hari['status'] === 'hadir',
                                    'text-amber-500' => $hari['status'] === 'sakit',
                                    'text-blue-500'  => $hari['status'] === 'izin',
                                    'text-red-500'   => $hari['status'] === 'alpha',
                                ])>{{ ucfirst($hari['status']) }}</span>
                                @if($hari['jam_masuk'])
                                <span class="text-on-surface-variant text-xs ml-auto">
                                    {{ $hari['jam_masuk'] }} – {{ $hari['jam_keluar'] ?? '...' }}
                                </span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @empty
        <div class="bg-surface-container-lowest border border-surface-variant rounded-xl p-16 text-center">
            <p class="text-on-surface-variant">Tidak ada data proyek untuk periode ini.</p>
        </div>
        @endforelse
    </div>

    {{-- ══ TAB: REKAP PER PEKERJA ════════════════════════════════ --}}
    <div x-show="tab === 'pekerja'" x-transition>
        <p class="text-sm text-on-surface-variant mb-4">
            Periode: <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</strong>
        </p>

        <div class="mb-5 bg-surface-container-lowest border border-surface-variant rounded-xl p-4 flex flex-wrap gap-6 text-sm">
            <div>
                <p class="text-[10px] font-bold text-on-surface-variant uppercase mb-0.5">Total Pekerja</p>
                <p class="text-xl font-bold">{{ $rekapPekerja->count() }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-on-surface-variant uppercase mb-0.5">Total Hadir</p>
                <p class="text-xl font-bold text-green-600">{{ $rekapPekerja->sum('hadir') }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-on-surface-variant uppercase mb-0.5">Total Alpa</p>
                <p class="text-xl font-bold text-red-500">{{ $rekapPekerja->sum('alpha') }}</p>
            </div>
            <div class="ml-auto text-right">
                <p class="text-[10px] font-bold text-on-surface-variant uppercase mb-0.5">Estimasi Total Gaji</p>
                <p class="text-xl font-bold text-primary">Rp {{ number_format($rekapPekerja->sum('total_gaji')) }}</p>
            </div>
        </div>

        <div class="space-y-3">
            @forelse($rekapPekerja as $r)
            <div x-data="{ showDetail: false }"
                 class="bg-surface-container-lowest border border-surface-variant rounded-xl overflow-hidden">

                {{-- Card header --}}
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3 gap-3">
                        <div>
                            <p class="font-semibold text-base text-on-surface">{{ $r['nama'] }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">{{ $r['peran'] ?? '-' }} · {{ $r['proyek'] }}</p>
                        </div>
                    </div>

                    {{-- Status counts --}}
                    <div class="grid grid-cols-4 gap-3 mb-4">
                        <div>
                            <p class="text-2xl font-bold text-green-600">{{ $r['hadir'] }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Hadir</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold {{ $r['sakit'] > 0 ? 'text-amber-500' : 'text-on-surface-variant' }}">{{ $r['sakit'] }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Sakit</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold {{ $r['izin'] > 0 ? 'text-blue-500' : 'text-on-surface-variant' }}">{{ $r['izin'] }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Izin</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold {{ $r['alpha'] > 0 ? 'text-red-500' : 'text-on-surface-variant' }}">{{ $r['alpha'] }}</p>
                            <p class="text-xs text-on-surface-variant mt-0.5">Alpa</p>
                        </div>
                    </div>

                    {{-- Summary row --}}
                    <div class="border-t border-surface-variant pt-3 space-y-1.5 mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-on-surface-variant">Total hari hadir</span>
                            <span class="font-semibold">{{ $r['hadir'] }} hari</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-on-surface-variant">Total lembur</span>
                            <span class="font-semibold">{{ $r['lembur_label'] }}</span>
                        </div>
                        @if($r['tarif_harian'] > 0)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-on-surface-variant">Estimasi total upah</span>
                            <span class="font-bold text-primary">Rp {{ number_format($r['total_gaji']) }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Toggle button --}}
                    <button @click="showDetail = !showDetail"
                            class="w-full py-2.5 border border-outline-variant rounded-lg text-sm font-semibold text-on-surface hover:bg-surface-container-low transition-colors flex items-center justify-center gap-2">
                        <span x-text="showDetail ? 'Tutup Detail Absensi' : 'Lihat Detail Absensi'"></span>
                        <span class="material-symbols-outlined text-sm transition-transform" :class="showDetail ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    {{-- Slip Gaji --}}
                    <a href="{{ route('absensi.slip-gaji', [$r['pekerja_id'], 'bulan' => $bulan]) }}"
                       target="_blank"
                       class="mt-2 w-full py-2.5 border border-outline-variant rounded-lg text-sm font-semibold text-on-surface hover:bg-surface-container-low transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> Cetak Slip Gaji
                    </a>
                </div>

                {{-- Detail harian --}}
                <div x-show="showDetail" x-transition class="border-t border-surface-variant px-5 py-4 space-y-1.5">
                    @foreach($r['detail_harian'] as $hari)
                    <div class="flex items-center gap-3 text-sm py-1 border-b border-surface-variant/50 last:border-0">
                        <span @class([
                            'w-2 h-2 rounded-full shrink-0',
                            'bg-green-500' => $hari['status'] === 'hadir',
                            'bg-amber-400' => $hari['status'] === 'sakit',
                            'bg-blue-400'  => $hari['status'] === 'izin',
                            'bg-red-400'   => $hari['status'] === 'alpha',
                        ])></span>
                        <span class="text-on-surface-variant flex-1">{{ $hari['tanggal'] }}</span>
                        <span @class([
                            'font-semibold capitalize w-16',
                            'text-green-600' => $hari['status'] === 'hadir',
                            'text-amber-500' => $hari['status'] === 'sakit',
                            'text-blue-500'  => $hari['status'] === 'izin',
                            'text-red-500'   => $hari['status'] === 'alpha',
                        ])>{{ ucfirst($hari['status']) }}</span>
                        @if($hari['jam_masuk'])
                        <span class="text-on-surface-variant text-xs text-right">
                            {{ $hari['jam_masuk'] }} – {{ $hari['jam_keluar'] ?? '...' }}
                        </span>
                        @endif
                        @if($hari['keterangan'])
                        <span class="text-on-surface-variant text-xs italic">{{ $hari['keterangan'] }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="bg-surface-container-lowest border border-surface-variant rounded-xl p-16 text-center">
                <p class="text-on-surface-variant">Tidak ada data pekerja untuk periode ini.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>
{{-- end x-data tab --}}

@endif

@endsection
