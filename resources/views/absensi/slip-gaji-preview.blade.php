@extends('layouts.app')

@section('title', 'Preview Slip Gaji')
@section('page-title', 'Slip Gaji')
@section('back-url', route('absensi.rekap'))

@section('content')
<div class="max-w-3xl mx-auto">

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="font-headline-md text-on-surface">Preview Slip Gaji</h1>
        <p class="text-sm text-on-surface-variant mt-0.5">
            {{ $pekerja->nama }} &mdash;
            {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}
        </p>
    </div>
    <a href="{{ route('absensi.rekap', ['bulan' => $bulan]) }}"
       class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm hover:bg-surface-container-low transition-colors">
        <span class="material-symbols-outlined text-sm">arrow_back</span> Kembali
    </a>
</div>

<form method="POST" action="{{ route('absensi.slip-gaji.cetak', [$pekerja, 'bulan' => $bulan]) }}">
@csrf
<input type="hidden" name="bulan" value="{{ $bulan }}">

{{-- ══ PREVIEW CARD ══════════════════════════════════════════════ --}}
<div class="bg-white border border-outline-variant rounded-xl overflow-hidden shadow-sm mb-6">

    {{-- Kop mini --}}
    @php
        use App\Models\PengaturanPerusahaan;
        $kopNama   = $perusahaan?->nama ?? PengaturanPerusahaan::current()->nama_perusahaan ?? config('app.name');
        $kopAlamat = $perusahaan?->alamat ?? PengaturanPerusahaan::current()->alamat ?? '';
        $kopTelp   = $perusahaan?->telepon ?? PengaturanPerusahaan::current()->telepon ?? '';
        $kopLogo   = null;
        if ($perusahaan?->logo_path) {
            $kopLogo = asset('storage/' . $perusahaan->logo_path);
        } elseif (($pengaturan = PengaturanPerusahaan::current()) && $pengaturan->logo_path) {
            $kopLogo = asset('storage/' . $pengaturan->logo_path);
        }
    @endphp
    <div class="bg-surface-container-lowest border-b border-outline-variant px-6 py-4 flex items-center gap-4">
        @if($kopLogo)
        <img src="{{ $kopLogo }}" alt="logo" class="h-12 w-auto object-contain shrink-0">
        @else
        <div class="h-12 w-12 bg-surface-container-low rounded flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-on-surface-variant">business</span>
        </div>
        @endif
        <div>
            <p class="font-bold text-sm uppercase">{{ $kopNama }}</p>
            @if($kopAlamat)
            <p class="text-xs text-on-surface-variant">{{ $kopAlamat }}</p>
            @endif
            @if($kopTelp)
            <p class="text-xs text-on-surface-variant">Telp. {{ $kopTelp }}</p>
            @endif
        </div>
        <div class="ml-auto text-right">
            <p class="font-bold text-sm uppercase tracking-wide">Slip Gaji</p>
            <p class="text-xs text-on-surface-variant">
                {{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}
            </p>
        </div>
    </div>

    <div class="px-6 py-5 space-y-6">

        {{-- ── INFORMASI KARYAWAN ─────────────────────────────── --}}
        <section>
            <p class="font-label-caps text-[11px] text-on-surface-variant border-b border-outline-variant pb-1 mb-3 tracking-widest">INFORMASI KARYAWAN</p>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <label class="text-sm text-on-surface-variant w-40 shrink-0">Nama Karyawan</label>
                    <input type="text" name="nama_karyawan" value="{{ old('nama_karyawan', $pekerja->nama) }}"
                           class="flex-1 px-3 py-1.5 border border-outline-variant rounded-lg text-sm bg-surface focus:ring-2 focus:ring-primary focus:border-primary"/>
                </div>
                <div class="flex items-center gap-3">
                    <label class="text-sm text-on-surface-variant w-40 shrink-0">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pekerja->peran ?? '') }}"
                           class="flex-1 px-3 py-1.5 border border-outline-variant rounded-lg text-sm bg-surface focus:ring-2 focus:ring-primary focus:border-primary"/>
                </div>
                <div class="flex items-center gap-3">
                    <label class="text-sm text-on-surface-variant w-40 shrink-0">Proyek</label>
                    <input type="text" name="proyek_nama" value="{{ old('proyek_nama', $pekerja->proyek?->nama ?? '') }}"
                           class="flex-1 px-3 py-1.5 border border-outline-variant rounded-lg text-sm bg-surface focus:ring-2 focus:ring-primary focus:border-primary"/>
                </div>
                <div class="flex items-center gap-3">
                    <label class="text-sm text-on-surface-variant w-40 shrink-0">Periode</label>
                    <span class="text-sm font-medium">{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</span>
                </div>
            </div>
        </section>

        {{-- ── RINCIAN PENGHASILAN ─────────────────────────────── --}}
        <section>
            <p class="font-label-caps text-[11px] text-on-surface-variant border-b border-outline-variant pb-1 mb-3 tracking-widest">RINCIAN PENGHASILAN</p>
            <div class="space-y-2">
                <div class="flex justify-between text-sm py-1 border-b border-dashed border-outline-variant/50">
                    <span class="text-on-surface-variant">Upah harian</span>
                    <span class="font-medium">Rp{{ number_format($pekerja->tarif_harian ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm py-1 border-b border-dashed border-outline-variant/50">
                    <span class="text-on-surface-variant">Jumlah hari hadir</span>
                    <span class="font-medium">{{ $totalHadir }} hari</span>
                </div>
                <div class="flex justify-between text-sm py-1 border-b border-dashed border-outline-variant/50">
                    <span class="text-on-surface-variant">Total gaji berdasarkan kehadiran</span>
                    <span class="font-medium">Rp{{ number_format($upahPokok, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm py-1 border-b border-dashed border-outline-variant/50">
                    <span class="text-on-surface-variant">Jam lembur</span>
                    <span class="font-medium">
                        @if($jamLembur > 0 || $menitLembur > 0)
                            {{ $jamLembur > 0 ? $jamLembur . ' jam' : '' }}{{ $menitLembur > 0 ? ' ' . $menitLembur . ' mnt' : '' }}
                        @else
                            -
                        @endif
                    </span>
                </div>
                <div class="flex justify-between text-sm py-1">
                    <span class="text-on-surface-variant">Upah lembur</span>
                    <span class="font-medium">Rp{{ number_format($upahLembur, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>

        {{-- ── RINCIAN POTONGAN ────────────────────────────────── --}}
        <section x-data="potonganManager()">
            <div class="flex items-center justify-between border-b border-outline-variant pb-1 mb-3">
                <p class="font-label-caps text-[11px] text-on-surface-variant tracking-widest">RINCIAN POTONGAN</p>
                <button type="button" @click="tambah()"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline">
                    <span class="material-symbols-outlined text-sm">add</span> Tambah Potongan
                </button>
            </div>

            <div class="space-y-2" id="potongan-list">
                <template x-for="(item, i) in items" :key="i">
                    <div class="flex items-center gap-2">
                        <input type="text" :name="'potongan_nama[' + i + ']'" x-model="item.nama"
                               placeholder="Nama potongan (cth: Pinjaman)"
                               class="flex-1 px-3 py-1.5 border border-outline-variant rounded-lg text-sm bg-surface focus:ring-2 focus:ring-primary focus:border-primary"/>
                        <div class="relative w-44">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-on-surface-variant">Rp</span>
                            <input type="text" :name="'potongan_jumlah[' + i + ']'" x-model="item.jumlah"
                                   @input="item.jumlah = formatRupiah($event.target.value)"
                                   placeholder="0"
                                   class="w-full pl-8 pr-3 py-1.5 border border-outline-variant rounded-lg text-sm bg-surface text-right focus:ring-2 focus:ring-primary focus:border-primary"/>
                        </div>
                        <button type="button" @click="hapus(i)"
                                class="p-1.5 text-on-surface-variant hover:text-red-600 hover:bg-red-50 rounded transition-colors">
                            <span class="material-symbols-outlined text-sm">delete</span>
                        </button>
                    </div>
                </template>
                <p x-show="items.length === 0" class="text-sm text-on-surface-variant italic">Tidak ada potongan.</p>
            </div>
        </section>

        {{-- ── TOTAL ───────────────────────────────────────────── --}}
        <section class="border-t border-outline-variant pt-4 space-y-1.5">
            <div class="flex justify-between text-sm">
                <span class="font-semibold">TOTAL PENGHASILAN</span>
                <span class="font-semibold">Rp{{ number_format($totalPenghasilan, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-on-surface-variant" id="total-potongan-preview">
                <span class="font-semibold">TOTAL POTONGAN</span>
                <span class="font-semibold">Rp0</span>
            </div>
            <div class="mt-3 bg-on-surface rounded-lg px-5 py-4 flex justify-between items-center">
                <span class="text-white font-bold text-sm uppercase tracking-wide">Total Gaji Bersih</span>
                <span class="text-white font-bold text-xl" id="total-bersih-preview">
                    Rp{{ number_format($totalPenghasilan, 0, ',', '.') }}
                </span>
            </div>
        </section>

        {{-- ── CATATAN ─────────────────────────────────────────── --}}
        <section>
            <label class="block font-label-caps text-[11px] text-on-surface-variant tracking-widest mb-1">CATATAN (opsional)</label>
            <textarea name="catatan" rows="2"
                      placeholder="Misal: Terbilang: ..."
                      class="w-full px-3 py-2 border border-outline-variant rounded-lg text-sm bg-surface focus:ring-2 focus:ring-primary resize-none">{{ old('catatan') }}</textarea>
        </section>

    </div>{{-- end px-6 --}}
</div>{{-- end card --}}

{{-- Tombol Cetak --}}
<div class="flex justify-end gap-3">
    <a href="{{ route('absensi.rekap', ['bulan' => $bulan]) }}"
       class="px-5 py-2.5 border border-outline-variant rounded-lg text-sm font-semibold hover:bg-surface-container-low transition-colors">
        Batal
    </a>
    <button type="submit"
            class="inline-flex items-center gap-2 px-6 py-2.5 bg-on-surface text-white rounded-lg text-sm font-bold hover:bg-black/80 transition-colors">
        <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
        Download PDF
    </button>
</div>

</form>
</div>

<script>
function potonganManager() {
    return {
        items: [],
        tambah() {
            this.items.push({ nama: '', jumlah: '' });
            this.$nextTick(() => this.updateTotal());
        },
        hapus(i) {
            this.items.splice(i, 1);
            this.$nextTick(() => this.updateTotal());
        },
        formatRupiah(val) {
            const num = parseInt(val.replace(/\D/g, '')) || 0;
            return num > 0 ? num.toLocaleString('id-ID') : '';
        },
        updateTotal() {
            const total = this.items.reduce((sum, item) => {
                return sum + (parseInt(String(item.jumlah).replace(/\D/g, '')) || 0);
            }, 0);
            const penghasilan = {{ $totalPenghasilan }};
            const bersih = penghasilan - total;

            const fmt = (n) => 'Rp' + n.toLocaleString('id-ID');

            const elPot = document.getElementById('total-potongan-preview');
            if (elPot) elPot.querySelector('span:last-child').textContent = fmt(total);

            const elBersih = document.getElementById('total-bersih-preview');
            if (elBersih) elBersih.textContent = fmt(bersih);
        },
        init() {
            this.$watch('items', () => this.updateTotal(), { deep: true });
        }
    }
}
</script>
@endsection
