@extends('layouts.app')

@section('title', 'RAB Cut and Fill')
@section('page-title', 'RAB')
@section('back-url', route('rab.show', $proyek))

@section('content')
{{-- Breadcrumb & Header --}}
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <div class="flex items-center gap-2 text-sm text-on-surface-variant mb-2">
            <a href="{{ route('proyek.index') }}">Proyek</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('proyek.show', $proyek) }}">{{ $proyek->nama }}</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a href="{{ route('rab.show', $proyek) }}">RAB Detail</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary font-semibold">RAB Cut and Fill</span>
        </div>
        <h2 class="font-display-lg text-display-lg text-primary">RAB Cut and Fill</h2>
        <p class="text-on-surface-variant">{{ $proyek->nama }} &mdash; {{ $proyek->kode_proyek }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('rab.show', $proyek) }}"
           class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors text-sm">
            <span class="material-symbols-outlined text-sm">arrow_back</span> RAB Detail
        </a>
        @can('manage-rab')
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false"
                    class="px-4 py-2 border border-outline-variant rounded flex items-center gap-2 hover:bg-surface-container-low transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">download</span> Export
                <span class="material-symbols-outlined text-[16px]">expand_more</span>
            </button>
            <div x-show="open" x-transition
                 class="absolute left-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px]">
                <a href="{{ route('rab.cut-fill.export', $proyek) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
                </a>
                <a href="{{ route('rab.cut-fill.pdf', $proyek) }}"
                   class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                    <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
                </a>
            </div>
        </div>
        <button onclick="document.getElementById('form-cut-fill').classList.toggle('hidden')"
                class="px-4 py-2 bg-primary text-white rounded flex items-center gap-2 hover:bg-black transition-colors text-sm">
            <span class="material-symbols-outlined text-sm">add</span> Tambah Item
        </button>
        @endcan
    </div>
</div>

{{-- Navigasi sub-modul RAB --}}
<div class="flex gap-1 mb-8 border-b border-surface-variant">
    <a href="{{ route('rab.show', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Detail RAB
    </a>
    <a href="{{ route('rab.rekap', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Rekapitulasi
    </a>
    <a href="{{ route('rab.cut-fill', $proyek) }}"
       class="px-4 py-2.5 text-sm font-semibold border-b-2 border-primary text-primary">
        Cut and Fill
    </a>
    <a href="{{ route('rab.bobot', $proyek) }}"
       class="px-4 py-2.5 text-sm font-medium text-on-surface-variant hover:text-primary hover:border-b-2 hover:border-primary transition-all">
        Bobot Pekerjaan
    </a>
</div>

{{-- Form Tambah Item (PM only) --}}
@can('manage-rab')
<div id="form-cut-fill" class="hidden mb-8 bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-outline-variant">
        <h4 id="form-cf-title" class="font-headline-sm text-[14px]">Tambah Item Cut and Fill</h4>
    </div>
    <form id="form-cf" method="POST" action="{{ route('rab.cut-fill.store', $proyek) }}"
          class="p-6 grid grid-cols-1 md:grid-cols-6 gap-4">
        @csrf
        <input type="hidden" name="_method" id="form-cf-method" value="POST"/>

        <div class="md:col-span-2">
            <label class="block text-xs text-on-surface-variant mb-1">Kelompok</label>
            <select name="kelompok" id="cf-kelompok"
                    class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                    required onchange="updateNamaKelompok(this)">
                @foreach($kelompokOptions as $kode => $nama)
                    <option value="{{ $kode }}" data-nama="{{ $nama }}">{{ $kode }} — {{ $nama }}</option>
                @endforeach
                <option value="lainnya" data-nama="">Lainnya (custom)</option>
            </select>
        </div>
        <input type="hidden" name="nama_kelompok" id="cf-nama-kelompok" value="{{ array_values($kelompokOptions)[0] }}"/>

        <div class="md:col-span-4">
            <label class="block text-xs text-on-surface-variant mb-1">Uraian Pekerjaan</label>
            <input name="uraian_pekerjaan" id="cf-uraian"
                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </div>
        <div class="md:col-span-1">
            <label class="block text-xs text-on-surface-variant mb-1">Qty</label>
            <input type="number" step="0.01" name="qty" id="cf-qty"
                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </div>
        <div class="md:col-span-1">
            <label class="block text-xs text-on-surface-variant mb-1">Satuan</label>
            <input name="satuan" id="cf-satuan"
                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs text-on-surface-variant mb-1">Harga Satuan (Rp)</label>
            <input type="number" step="0.01" name="harga_satuan" id="cf-harga"
                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm" required/>
        </div>
        <div class="md:col-span-2 flex items-end gap-2">
            <button type="submit" id="form-cf-submit"
                    class="px-5 py-2 bg-primary text-white rounded text-sm hover:bg-black transition-colors">
                Simpan Item
            </button>
            <button type="button" id="form-cf-cancel"
                    class="hidden px-4 py-2 border border-outline-variant rounded text-sm hover:bg-surface-container-low"
                    onclick="resetCfForm()">
                Batal Edit
            </button>
        </div>
    </form>
</div>
@endcan

{{-- Summary --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
        <p class="font-label-caps text-on-surface-variant mb-1 text-[11px]">TOTAL BIAYA CUT AND FILL</p>
        <p class="text-2xl font-bold text-primary">Rp {{ number_format($total, 0, ',', '.') }}</p>
    </div>
    <div class="bg-surface-container-lowest border border-surface-variant p-6 rounded-lg">
        <p class="font-label-caps text-on-surface-variant mb-1 text-[11px]">DIBULATKAN</p>
        <p class="text-2xl font-bold">Rp {{ number_format($totalBulatkan, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Tabel per kelompok --}}
<div class="space-y-6">
    @forelse($grouped as $kelompok => $group)
    <div class="bg-surface-container-lowest border border-surface-variant rounded-lg overflow-hidden">
        {{-- Header kelompok --}}
        <div class="px-6 py-3 bg-surface-container-low border-b border-surface-variant flex justify-between items-center">
            <div>
                <span class="font-bold text-primary mr-2">{{ $kelompok }}</span>
                <span class="font-bold uppercase">{{ $group['nama_kelompok'] }}</span>
            </div>
            <span class="font-bold text-sm">Rp {{ number_format($group['subtotal'], 0, ',', '.') }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-4 py-2 text-left font-label-caps text-[10px] text-on-surface-variant w-10">No</th>
                        <th class="px-4 py-2 text-left font-label-caps text-[10px] text-on-surface-variant">Uraian Pekerjaan</th>
                        <th class="px-4 py-2 text-center font-label-caps text-[10px] text-on-surface-variant w-24">Qty</th>
                        <th class="px-4 py-2 text-center font-label-caps text-[10px] text-on-surface-variant w-16">Unit</th>
                        <th class="px-4 py-2 text-right font-label-caps text-[10px] text-on-surface-variant w-36">Harga Satuan (Rp)</th>
                        <th class="px-4 py-2 text-right font-label-caps text-[10px] text-on-surface-variant w-36">Jumlah (Rp)</th>
                        @can('manage-rab')
                        <th class="px-4 py-2 text-center font-label-caps text-[10px] text-on-surface-variant w-24">Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant">
                    @foreach($group['items'] as $i => $item)
                    <tr class="hover:bg-surface-container-low/40 transition-colors">
                        <td class="px-4 py-3 text-on-surface-variant">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">{{ $item->uraian_pekerjaan }}</td>
                        <td class="px-4 py-3 text-center">{{ number_format($item->qty, 2, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">{{ $item->satuan }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        @can('manage-rab')
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                        class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all"
                                        title="Edit"
                                        onclick="editCfItem({
                                            kelompok: {{ Js::from($item->kelompok) }},
                                            nama_kelompok: {{ Js::from($item->nama_kelompok) }},
                                            uraian_pekerjaan: {{ Js::from($item->uraian_pekerjaan) }},
                                            qty: {{ Js::from($item->qty) }},
                                            satuan: {{ Js::from($item->satuan) }},
                                            harga_satuan: {{ Js::from($item->harga_satuan) }},
                                            updateUrl: {{ Js::from(route('rab.cut-fill.update', [$proyek, $item])) }}
                                        })">
                                    <span class="material-symbols-outlined text-[18px]">edit</span>
                                </button>
                                <form method="POST" action="{{ route('rab.cut-fill.destroy', [$proyek, $item]) }}"
                                      onsubmit="return confirm('Hapus item ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all"
                                            title="Hapus">
                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endcan
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-surface-container-low border-t-2 border-outline-variant">
                        <td colspan="{{ auth()->user()->can('manage-rab') ? 5 : 4 }}"
                            class="px-4 py-3 text-right font-bold uppercase text-sm">
                            Jumlah {{ $kelompok }}
                        </td>
                        <td class="px-4 py-3 text-right font-bold">
                            Rp {{ number_format($group['subtotal'], 0, ',', '.') }}
                        </td>
                        @can('manage-rab')<td></td>@endcan
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @empty
    <div class="bg-surface-container-lowest border border-surface-variant rounded-lg p-10 text-center text-on-surface-variant">
        Belum ada item RAB Cut and Fill.
        @can('manage-rab')
        Klik <strong>Tambah Item</strong> untuk memulai.
        @endcan
    </div>
    @endforelse
</div>

{{-- Total Footer --}}
@if($grouped->isNotEmpty())
<div class="mt-6 bg-primary text-white p-6 rounded-lg flex justify-between items-center">
    <span class="font-bold uppercase">Total Biaya Cut and Fill</span>
    <span class="text-xl font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
</div>
<div class="mt-2 bg-surface-container-low border border-surface-variant p-4 rounded-lg flex justify-between items-center">
    <span class="font-bold uppercase text-sm">Dibulatkan</span>
    <span class="text-lg font-bold">Rp {{ number_format($totalBulatkan, 0, ',', '.') }}</span>
</div>
@endif

@can('manage-rab')
<script>
const CF_STORE_URL = "{{ route('rab.cut-fill.store', $proyek) }}";
const kelompokNama = @json($kelompokOptions);

function updateNamaKelompok(sel) {
    const opt = sel.options[sel.selectedIndex];
    const nama = opt.getAttribute('data-nama') || '';
    document.getElementById('cf-nama-kelompok').value = nama;
}

function editCfItem(item) {
    // Isi form
    const selKelompok = document.getElementById('cf-kelompok');
    let matched = false;
    for (let i = 0; i < selKelompok.options.length; i++) {
        if (selKelompok.options[i].value === item.kelompok) {
            selKelompok.selectedIndex = i;
            matched = true;
            break;
        }
    }
    if (!matched) {
        // set ke "lainnya"
        selKelompok.value = 'lainnya';
    }
    document.getElementById('cf-nama-kelompok').value = item.nama_kelompok;
    document.getElementById('cf-uraian').value  = item.uraian_pekerjaan;
    document.getElementById('cf-qty').value     = item.qty;
    document.getElementById('cf-satuan').value  = item.satuan;
    document.getElementById('cf-harga').value   = item.harga_satuan;

    const form = document.getElementById('form-cf');
    form.action = item.updateUrl;
    document.getElementById('form-cf-method').value  = 'PUT';
    document.getElementById('form-cf-title').textContent = 'Edit Item: ' + item.uraian_pekerjaan;
    document.getElementById('form-cf-submit').textContent = 'Simpan Perubahan';
    document.getElementById('form-cf-cancel').classList.remove('hidden');

    document.getElementById('form-cut-fill').classList.remove('hidden');
    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function resetCfForm() {
    const form = document.getElementById('form-cf');
    form.reset();
    form.action = CF_STORE_URL;
    document.getElementById('form-cf-method').value = 'POST';
    document.getElementById('form-cf-title').textContent = 'Tambah Item Cut and Fill';
    document.getElementById('form-cf-submit').textContent = 'Simpan Item';
    document.getElementById('form-cf-cancel').classList.add('hidden');
    // Reset nama kelompok ke default
    const sel = document.getElementById('cf-kelompok');
    document.getElementById('cf-nama-kelompok').value =
        sel.options[0].getAttribute('data-nama') || '';
}
</script>
@endcan
@endsection
