@extends('layouts.app')

@section('title', 'Modul Keuangan')
@section('page-title', 'Keuangan')

@section('content')
<div class="flex justify-end mb-6">
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.outside="open = false"
            class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors">
        <span class="material-symbols-outlined text-sm">download</span> EXPORT
        <span class="material-symbols-outlined text-[16px]">expand_more</span>
    </button>
    <div x-show="open" x-transition
         class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
        <a href="{{ route('keuangan.export', request()->only('proyek_id')) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
        </a>
        <a href="{{ route('keuangan.pdf', request()->only('proyek_id')) }}"
           class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
            <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
        </a>
    </div>
</div>
</div>
<!-- Summary Bento Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
<!-- Pemasukan -->
<div class="bg-surface-container-lowest p-6 border border-surface-variant rounded-lg transition-all hover:border-primary group">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-surface-container-low rounded-lg text-primary group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">trending_up</span>
</div>
<span class="font-label-caps text-[10px] text-green-600 bg-green-50 px-2 py-1 rounded">Bulanan</span>
</div>
<p class="font-label-caps text-on-surface-variant mb-1">Total Pemasukan</p>
<p class="font-stat-number text-stat-number">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
<div class="mt-4 flex items-center text-[12px] text-green-600">
<span class="material-symbols-outlined text-[16px] mr-1">arrow_upward</span>
<span>Total sepanjang waktu</span>
</div>
</div>
<!-- Pengeluaran -->
<div class="bg-surface-container-lowest p-6 border border-surface-variant rounded-lg transition-all hover:border-primary group">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-surface-container-low rounded-lg text-primary group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">trending_down</span>
</div>
<span class="font-label-caps text-[10px] text-red-600 bg-red-50 px-2 py-1 rounded">Bulanan</span>
</div>
<p class="font-label-caps text-on-surface-variant mb-1">Total Pengeluaran</p>
<p class="font-stat-number text-stat-number">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
<div class="mt-4 flex items-center text-[12px] text-red-600">
<span class="material-symbols-outlined text-[16px] mr-1">arrow_downward</span>
<span>Total sepanjang waktu</span>
</div>
</div>
<!-- Sisa Budget -->
<div class="bg-surface-container-lowest p-6 border border-surface-variant rounded-lg transition-all hover:border-primary group">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-surface-container-low rounded-lg text-primary group-hover:bg-primary group-hover:text-white transition-colors">
<span class="material-symbols-outlined">account_balance_wallet</span>
</div>
</div>
@php
    $saldo = $totalPemasukan - $totalPengeluaran;
    $persenTerpakai = $totalPemasukan > 0 ? round(($totalPengeluaran / $totalPemasukan) * 100, 1) : 0;
@endphp
<p class="font-label-caps text-on-surface-variant mb-1">Saldo</p>
<p class="font-stat-number text-stat-number">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
<div class="mt-4 w-full bg-surface-container-low h-1.5 rounded-full overflow-hidden">
<div class="bg-primary h-full" style="width: {{ min(100, $persenTerpakai) }}%;"></div>
</div>
</div>
<!-- % Penggunaan -->
<div class="bg-primary text-white p-6 rounded-lg transition-all hover:bg-black group">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-white/10 rounded-lg text-white">
<span class="material-symbols-outlined">pie_chart</span>
</div>
</div>
<p class="font-label-caps text-white/70 mb-1">Rasio Pengeluaran</p>
<p class="font-stat-number text-stat-number">{{ $persenTerpakai }}%</p>
<p class="mt-4 text-[12px] text-white/60">Dari total pemasukan tercatat</p>
</div>
</div>
<!-- Charts & Actions Area -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
<!-- Left: Chart & Actions -->
<div class="lg:col-span-2 space-y-6">
<!-- Action Bar -->
<div class="bg-surface-container-lowest border border-surface-variant p-4 rounded-lg flex flex-wrap gap-4 items-center justify-between">
<div class="flex gap-2">
@can('manage-keuangan')
<button class="bg-primary text-white px-4 py-2 rounded-lg font-headline-sm text-[14px] flex items-center gap-2 hover:bg-[#222] active:scale-95 transition-all" onclick="document.getElementById('form-tambah-transaksi').classList.toggle('hidden')">
<span class="material-symbols-outlined text-[20px]">add</span>
                            Tambah Transaksi
                        </button>
@endcan
</div>
<div class="flex items-center gap-3">
<form method="GET">
<select name="jenis" onchange="this.form.submit()" class="border border-surface-variant rounded-lg px-3 py-2 text-body-sm">
    <option value="">Semua Jenis</option>
    <option value="pemasukan" {{ request('jenis') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
    <option value="pengeluaran" {{ request('jenis') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
</select>
</form>
</div>
</div>

@can('manage-keuangan')
<div id="form-tambah-transaksi" class="hidden bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden">
    <form method="POST" action="{{ route('keuangan.store') }}" enctype="multipart/form-data" id="form-transaksi">
        @csrf
        <input type="hidden" name="ocr_raw_text" id="ocr_raw_text"/>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 divide-y lg:divide-y-0 lg:divide-x divide-surface-variant">

            {{-- KIRI: Upload & Preview Foto Nota --}}
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between mb-1">
                    <h4 class="font-label-caps text-[11px] text-on-surface-variant">FOTO NOTA / STRUK (OPSIONAL)</h4>
                    <button type="button" id="btn-ocr"
                            class="hidden items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-xs rounded-lg hover:bg-black transition-colors"
                            onclick="jalankanOCR()">
                        <span class="material-symbols-outlined text-[15px]">document_scanner</span> Scan OCR
                    </button>
                </div>

                <label id="upload-label"
                       class="flex flex-col items-center justify-center w-full h-52 border-2 border-dashed border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-[42px] text-on-surface-variant mb-2">receipt_long</span>
                    <p class="text-sm font-semibold text-on-surface-variant">Klik untuk upload foto nota</p>
                    <p class="text-xs text-on-surface-variant mt-1">JPG, PNG — maks. 5MB</p>
                    <input type="file" name="foto_nota" id="ocr-file-input" accept="image/*" class="hidden"
                           onchange="previewNotaInline(this)"/>
                </label>

                <div id="ocr-preview-wrap" class="hidden">
                    <img id="ocr-preview-img"
                         class="w-full rounded-xl border border-outline-variant object-contain max-h-72"
                         alt="Preview nota"/>
                    <button type="button" onclick="hapusFotoInline()"
                            class="mt-2 text-xs text-error hover:underline flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">delete</span> Hapus foto
                    </button>
                </div>

                <div id="ocr-status" class="hidden p-3 rounded-lg text-sm"></div>
            </div>

            {{-- KANAN: Form Detail Transaksi --}}
            <div class="p-6">
                <h4 class="font-label-caps text-[11px] text-on-surface-variant mb-4">DETAIL TRANSAKSI</h4>
                <div class="grid grid-cols-2 gap-4">
                    <x-form-group name="jenis" label="Jenis">
                        <select name="jenis" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required>
                            <option value="pengeluaran" selected>Pengeluaran</option>
                            <option value="pemasukan">Pemasukan</option>
                        </select>
                    </x-form-group>
                    <x-form-group name="tanggal" label="Tanggal">
                        <input type="date" name="tanggal" id="ocr-tanggal"
                               class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                               required value="{{ now()->toDateString() }}"/>
                    </x-form-group>
                    <x-form-group name="kategori" label="Kategori">
                        <input name="kategori" id="ocr-kategori"
                               placeholder="Material, Upah, Operasional..."
                               class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                    </x-form-group>
                    <x-form-group name="jumlah" label="Jumlah (Rp)">
                        <input type="number" step="0.01" min="0" name="jumlah" id="ocr-jumlah"
                               placeholder="0"
                               class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
                    </x-form-group>
                    <x-form-group name="nama_toko" label="Nama Toko / Perusahaan">
                        <input name="nama_toko" id="ocr-toko"
                               placeholder="Toko Bangunan Maju Jaya"
                               class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                    </x-form-group>
                    <x-form-group name="proyek_id" label="Proyek (opsional)">
                        <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm">
                            <option value="">- Umum / Non-proyek -</option>
                            @foreach(\App\Models\Proyek::all() as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </x-form-group>
                    <div class="col-span-2">
                        <x-form-group name="keterangan" label="Keterangan">
                            <input name="keterangan" id="ocr-keterangan"
                                   placeholder="Keterangan tambahan..."
                                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                        </x-form-group>
                    </div>
                    <div class="col-span-2 flex justify-end">
                        <x-button type="submit">Simpan Transaksi</x-button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endcan
<!-- Monthly Spending Chart -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
<div class="flex justify-between items-center mb-8">
<h3 class="font-headline-sm">Pengeluaran Bulanan</h3>
<div class="flex gap-2">
<span class="flex items-center gap-1 text-[12px] text-on-surface-variant">
<span class="w-3 h-3 bg-primary rounded-full"></span> Realisasi
                            </span>
<span class="flex items-center gap-1 text-[12px] text-on-surface-variant">
<span class="w-3 h-3 bg-surface-container-high rounded-full"></span> Rencana
                            </span>
</div>
</div>
@php $maxMonthly = max($monthlyPengeluaran ?: [0]); $monthLabels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; @endphp
<div class="h-64 flex items-end justify-between gap-2 px-2 border-b border-surface-variant">
@foreach($monthlyPengeluaran as $month => $amount)
<div class="flex-1 h-full flex flex-col items-center justify-end gap-2 group" title="{{ $monthLabels[$month - 1] }}: Rp {{ number_format($amount, 0, ',', '.') }}">
<span class="text-[9px] text-on-surface-variant opacity-0 group-hover:opacity-100">{{ $amount ? number_format($amount / 1000000, 1) . 'Jt' : '-' }}</span>
<div class="w-full max-w-8 bg-primary rounded-t-sm transition-colors group-hover:bg-secondary" style="height: {{ $maxMonthly ? max(4, round(($amount / $maxMonthly) * 85)) : 4 }}%"></div>
<span class="font-label-caps text-[10px] mt-1">{{ $monthLabels[$month - 1] }}</span>
</div>
@endforeach
</div>
<p class="text-xs text-on-surface-variant mt-3">Pengeluaran tahun {{ now()->year }} dari transaksi tersimpan.</p>
</div>
</div>
<!-- Right: Category Distribution -->
<div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
<h3 class="font-headline-sm mb-6">Kategori Terbesar</h3>
<div class="space-y-6">
@php $categoryTotal = $categoryPengeluaran->sum(); @endphp
@forelse($categoryPengeluaran as $category => $amount)
@php $categoryPercent = $categoryTotal > 0 ? round(($amount / $categoryTotal) * 100) : 0; @endphp
<div>
<div class="flex justify-between mb-2"><span class="font-body-sm font-bold">{{ $category }}</span><span class="font-label-caps">{{ $categoryPercent }}%</span></div>
<div class="w-full bg-surface-container-low h-2 rounded-full"><div class="bg-primary h-full rounded-full" style="width: {{ $categoryPercent }}%;"></div></div>
</div>
@empty
<p class="text-sm text-on-surface-variant">Belum ada kategori pengeluaran.</p>
@endforelse
<div class="mt-10 p-4 border-t border-surface-variant">
<p class="font-label-caps text-on-surface-variant mb-4">Recent Uploads (OCR)</p>
<div class="flex -space-x-2 overflow-hidden">
@forelse($receiptUploads as $receipt)
<a href="{{ asset('storage/' . $receipt->foto_nota_path) }}" target="_blank"><img alt="Nota {{ $receipt->kategori }}" class="inline-block h-10 w-10 rounded-lg ring-2 ring-white object-cover" src="{{ asset('storage/' . $receipt->foto_nota_path) }}"/></a>
@empty
<span class="text-xs text-on-surface-variant">Belum ada nota terunggah.</span>
@endforelse
</div>
</div>
</div>
</div>
<!-- Transactions Table — full width in grid -->
<div class="lg:col-span-3 bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden">
<div class="px-6 py-4 border-b border-surface-variant flex justify-between items-center">
<h3 class="font-headline-sm">Daftar Transaksi</h3>
<span class="text-on-surface-variant font-label-caps text-[11px]">{{ $transaksis->total() }} total</span>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left text-[13px]">
<thead>
<tr class="bg-surface-container-low">
<th class="px-4 py-3 font-label-caps text-on-surface-variant whitespace-nowrap">Tanggal</th>
<th class="px-4 py-3 font-label-caps text-on-surface-variant whitespace-nowrap">Kategori</th>
<th class="px-4 py-3 font-label-caps text-on-surface-variant">Keterangan</th>
<th class="px-4 py-3 font-label-caps text-on-surface-variant whitespace-nowrap text-right">Jumlah</th>
<th class="px-4 py-3 font-label-caps text-on-surface-variant text-center whitespace-nowrap">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-variant">
@forelse($transaksis as $t)
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-4 py-3 whitespace-nowrap">{{ $t->tanggal->translatedFormat('d M Y') }}</td>
<td class="px-4 py-3">
<span class="px-2 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold rounded uppercase whitespace-nowrap">{{ $t->kategori }}</span>
</td>
<td class="px-4 py-3 font-semibold text-primary">
<div>{{ $t->keterangan ?? '-' }}</div>
@if($t->proyek)
<div class="text-[11px] text-on-surface-variant font-normal mt-0.5">{{ $t->proyek->nama }}</div>
@endif
</td>
<td class="px-4 py-3 font-bold text-right whitespace-nowrap {{ $t->jenis === 'pengeluaran' ? 'text-red-600' : 'text-green-600' }}">
{{ $t->jenis === 'pengeluaran' ? '-' : '+' }} Rp {{ number_format($t->jumlah, 0, ',', '.') }}
<div class="text-[10px] font-normal mt-0.5">
<span class="px-1.5 py-0.5 {{ $t->jenis === 'pengeluaran' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }} rounded uppercase">{{ $t->jenis }}</span>
</div>
</td>
<td class="px-4 py-3 text-center">
<div class="flex items-center justify-center gap-1.5">
<a href="{{ route('keuangan.show', $t) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Lihat detail">
<span class="material-symbols-outlined text-[18px]">visibility</span>
</a>
@can('manage-keuangan')
<a href="{{ route('keuangan.edit', $t) }}" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
<span class="material-symbols-outlined text-[18px]">edit</span>
</a>
<form method="POST" action="{{ route('keuangan.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg bg-surface-container-lowest text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
        <span class="material-symbols-outlined text-[18px]">delete</span>
    </button>
</form>
@endcan
</div>
</td>
</tr>
@empty
<tr><td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">Belum ada transaksi.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="px-6 py-4">{{ $transaksis->links() }}</div>
</div>

<script src="{{ asset('vendor/tesseract/tesseract.min.js') }}"></script>
<script>
// ── Preview foto ──────────────────────────────────────────────
function previewNotaInline(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('ocr-preview-img').src = e.target.result;
        document.getElementById('upload-label').classList.add('hidden');
        document.getElementById('ocr-preview-wrap').classList.remove('hidden');
        document.getElementById('btn-ocr').classList.remove('hidden');
        document.getElementById('btn-ocr').classList.add('flex');
        setOcrStatusInline('', '');
    };
    reader.readAsDataURL(file);
}

function hapusFotoInline() {
    document.getElementById('ocr-file-input').value = '';
    document.getElementById('ocr-preview-img').src = '';
    document.getElementById('ocr-preview-wrap').classList.add('hidden');
    document.getElementById('upload-label').classList.remove('hidden');
    document.getElementById('btn-ocr').classList.add('hidden');
    document.getElementById('btn-ocr').classList.remove('flex');
    setOcrStatusInline('', '');
}

function setOcrStatusInline(msg, type) {
    const el = document.getElementById('ocr-status');
    if (!msg) { el.classList.add('hidden'); return; }
    el.classList.remove('hidden','bg-amber-50','text-amber-800','bg-green-50','text-green-800','bg-red-50','text-red-800','bg-surface-container-low');
    const map = { warn: ['bg-amber-50','text-amber-800'], success: ['bg-green-50','text-green-800'], error: ['bg-red-50','text-red-800'] };
    (map[type] || ['bg-surface-container-low','text-on-surface']).forEach(c => el.classList.add(c));
    el.textContent = msg;
}

// ── OCR (dipanggil manual via tombol) ────────────────────────
async function jalankanOCR() {
    const file = document.getElementById('ocr-file-input').files[0];
    if (!file) return;

    const btn = document.getElementById('btn-ocr');
    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined text-[15px]">hourglass_empty</span> Memproses...';
    setOcrStatusInline('Menjalankan OCR, mohon tunggu...', 'warn');

    try {
        const { data } = await Tesseract.recognize(file, 'ind', {
            workerPath: "{{ asset('vendor/tesseract/worker.min.js') }}",
            corePath:   "{{ asset('vendor/tesseract/tesseract-core.wasm.js') }}",
            langPath:   "{{ asset('vendor/tesseract/lang') }}",
            gzip: true,
        });

        const text = data.text || '';
        document.getElementById('ocr_raw_text').value = text;
        const lines = text.split('\n').map(l => l.trim()).filter(Boolean);

        const namaToko = lines.find(l => l.length >= 3 && !/^[0-9\W]+$/.test(l)) || '';
        if (namaToko) document.getElementById('ocr-toko').value = namaToko;

        const tglMatch = text.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})/);
        if (tglMatch) {
            let [_, d, m, y] = tglMatch;
            if (y.length === 2) y = '20' + y;
            d = d.padStart(2,'0'); m = m.padStart(2,'0');
            if (+m <= 12 && +d <= 31) document.getElementById('ocr-tanggal').value = `${y}-${m}-${d}`;
        }

        function parseAngka(str) {
            return parseFloat(str.replace(/[^0-9.,]/g,'').replace(/\.(?=\d{3}(\D|$))/g,'').replace(',','.')) || 0;
        }
        const angkaRegex = /[0-9][0-9.,]{2,}/g;
        const totalLine = lines.find(l => /total|jumlah|grand/i.test(l));
        let nominal = 0;
        if (totalLine) {
            const found = totalLine.match(angkaRegex);
            if (found) nominal = Math.max(...found.map(parseAngka));
        }
        if (!nominal) {
            const allFound = text.match(angkaRegex);
            if (allFound) nominal = Math.max(...allFound.map(parseAngka));
        }
        if (nominal) document.getElementById('ocr-jumlah').value = nominal;

        if (namaToko && !document.getElementById('ocr-keterangan').value)
            document.getElementById('ocr-keterangan').value = 'Nota - ' + namaToko;
        if (!document.getElementById('ocr-kategori').value)
            document.getElementById('ocr-kategori').value = 'Nota/Struk';

        const terbaca = [];
        if (namaToko) terbaca.push('nama toko');
        if (tglMatch) terbaca.push('tanggal');
        if (nominal) terbaca.push('nominal');

        setOcrStatusInline(
            terbaca.length
                ? 'OCR selesai. Berhasil membaca: ' + terbaca.join(', ') + '. Periksa & koreksi sebelum simpan.'
                : 'OCR selesai tapi tidak berhasil membaca. Isi form secara manual.',
            terbaca.length ? 'success' : 'warn'
        );
    } catch(e) {
        console.error(e);
        setOcrStatusInline('OCR gagal. Isi form secara manual.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-[15px]">document_scanner</span> Scan OCR';
    }
}
</script>
@endsection
