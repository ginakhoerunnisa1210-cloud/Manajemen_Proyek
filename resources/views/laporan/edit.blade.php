@extends('layouts.app')

@section('title', 'Edit Laporan Harian')
@section('page-title', 'Laporan Harian')
@section('back-url', route('laporan.show', $laporan))

@section('content')
<div class="p-container-padding-mobile md:p-container-padding-desktop max-w-7xl mx-auto space-y-8">
<section class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
    <h3 class="font-display-lg text-display-lg text-primary">Edit Laporan Harian</h3>
    <p class="text-on-surface-variant">LH-{{ $laporan->id }} — {{ \Carbon\Carbon::parse($laporan->tanggal)->translatedFormat('d F Y') }}</p>
</div>
<a href="{{ route('laporan.show', $laporan) }}" class="inline-flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm font-bold hover:bg-surface-container-low transition-colors">
    <span class="material-symbols-outlined text-[16px]">arrow_back</span> Batal
</a>
</section>

<form method="POST" action="{{ route('laporan.update', $laporan) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<!-- Bento Form Grid -->
<section class="grid grid-cols-1 md:grid-cols-12 gap-grid-gutter">

<!-- ── Left Column ──────────────────────────────────────────── -->
<div class="md:col-span-8 space-y-grid-gutter">

    <!-- Basic Stats Card -->
    <div class="bg-surface-container-lowest p-6 border border-surface-variant shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-6">
        <div class="space-y-2">
            <label class="font-label-caps text-label-caps text-on-surface-variant">PROYEK</label>
            <select name="proyek_id" class="w-full custom-input" required>
                @foreach($proyeks as $p)
                    <option value="{{ $p->id }}" {{ $laporan->proyek_id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-2">
            <label class="font-label-caps text-label-caps text-on-surface-variant">TANGGAL</label>
            <input class="w-full custom-input" type="date" name="tanggal"
                   value="{{ \Carbon\Carbon::parse($laporan->tanggal)->toDateString() }}" required/>
        </div>
        <div class="space-y-2">
            <label class="font-label-caps text-label-caps text-on-surface-variant">CUACA</label>
            <select class="w-full custom-input" name="cuaca">
                @foreach(['Cerah', 'Berawan', 'Hujan Ringan', 'Hujan Lebat'] as $c)
                    <option {{ $laporan->cuaca === $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-2">
            <label class="font-label-caps text-label-caps text-on-surface-variant">JUMLAH PEKERJA</label>
            <div class="relative">
                <input class="w-full custom-input" type="number" name="jumlah_tenaga_kerja" min="0"
                       value="{{ $laporan->jumlah_tenaga_kerja }}"/>
                <span class="absolute right-3 top-3 text-body-sm text-on-surface-variant">Orang</span>
            </div>
        </div>
    </div>

    <!-- Detail Lapangan -->
    <section class="space-y-6">

        <!-- 1. Tenaga Kerja -->
        <div class="bg-surface-container-lowest border border-surface-variant p-6">
            <div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
                <h3 class="font-label-caps text-label-caps font-bold">1. TENAGA KERJA</h3>
                <button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('workers')">+ Tambah Baris</button>
            </div>
            <div id="workers-rows" class="space-y-2"></div>
        </div>

        <!-- 2. Bahan / Material -->
        <div class="bg-surface-container-lowest border border-surface-variant p-6">
            <div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
                <h3 class="font-label-caps text-label-caps font-bold">2. BAHAN / MATERIAL</h3>
                <button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('materials')">+ Tambah Baris</button>
            </div>
            <div id="materials-rows" class="space-y-2"></div>
        </div>

        <!-- 3. Alat / Peralatan -->
        <div class="bg-surface-container-lowest border border-surface-variant p-6">
            <div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
                <h3 class="font-label-caps text-label-caps font-bold">3. ALAT / PERALATAN</h3>
                <button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('tools')">+ Tambah Baris</button>
            </div>
            <div id="tools-rows" class="space-y-2"></div>
        </div>

        <!-- 4. Pekerjaan & Lampiran -->
        <div class="bg-surface-container-lowest border border-surface-variant p-6">
            <div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
                <h3 class="font-label-caps text-label-caps font-bold">4. PEKERJAAN & LAMPIRAN</h3>
                <button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('works')">+ Tambah Pekerjaan</button>
            </div>
            <div id="works-rows" class="space-y-3"></div>
        </div>

    </section>

    <!-- Main Activity Area -->
    <div class="bg-surface-container-lowest border border-surface-variant overflow-hidden">
        <div class="p-4 border-b border-surface-variant bg-surface-container-low">
            <span class="font-label-caps text-label-caps text-on-surface font-bold">AKTIVITAS PEKERJAAN</span>
        </div>
        <div class="p-6 space-y-4">
            <textarea class="w-full custom-input h-32" name="progress_hari_ini"
                      placeholder="Deskripsikan pekerjaan yang dilakukan hari ini...">{{ $laporan->progress_hari_ini }}</textarea>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant">KENDALA LAPANGAN</label>
                    <textarea class="w-full custom-input h-24" name="kendala">{{ $laporan->kendala }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant">PEKERJAAN YANG DIPERIKSA</label>
                        <textarea class="w-full custom-input h-24" name="pekerjaan_diperiksa">{{ $laporan->pekerjaan_diperiksa }}</textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant">INSTRUKSI YANG DIBERIKAN</label>
                        <textarea class="w-full custom-input h-24" name="instruksi">{{ $laporan->instruksi }}</textarea>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant">CATATAN / TINDAK LANJUT</label>
                    <textarea class="w-full custom-input h-24" name="catatan">{{ $laporan->catatan }}</textarea>
                </div>
            </div>
        </div>
    </div>

</div><!-- end left column -->

<!-- ── Right Column ─────────────────────────────────────────── -->
<div class="md:col-span-4 space-y-grid-gutter">

    <!-- Foto yang sudah ada -->
    @if(!empty($laporan->foto))
    <div class="bg-surface-container-lowest border border-surface-variant">
        <div class="p-4 border-b border-surface-variant bg-surface-container-low">
            <span class="font-label-caps text-label-caps text-on-surface font-bold">FOTO SUDAH ADA</span>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-3 gap-2">
                @foreach($laporan->foto as $idx => $f)
                <div class="relative group aspect-square">
                    <img src="{{ asset('storage/' . $f) }}"
                         class="w-full h-full object-cover rounded border border-outline-variant"
                         onerror="this.src=''; this.parentElement.querySelector('.broken-img').classList.remove('hidden')"/>
                    <div class="broken-img hidden w-full h-full bg-surface-container-high rounded flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-surface-variant text-2xl">broken_image</span>
                    </div>
                    <label class="absolute top-1 right-1 w-6 h-6 bg-black/70 rounded flex items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity"
                           title="Hapus foto ini">
                        <input type="checkbox" name="hapus_foto[]" value="{{ $idx }}" class="hidden peer"/>
                        <span class="material-symbols-outlined text-white text-[14px] peer-checked:text-error">delete</span>
                    </label>
                </div>
                @endforeach
            </div>
            <p class="text-[11px] text-on-surface-variant mt-2">Centang ikon hapus pada foto yang ingin dihapus.</p>
        </div>
    </div>
    @endif

    <!-- Tambah Foto Baru -->
    <div class="bg-surface-container-lowest border border-surface-variant">
        <div class="p-4 border-b border-surface-variant bg-surface-container-low">
            <span class="font-label-caps text-label-caps text-on-surface font-bold">TAMBAH FOTO BARU</span>
        </div>
        <div class="p-4">
            <label class="aspect-square border border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 hover:bg-surface-container-low transition-colors cursor-pointer w-full">
                <span class="material-symbols-outlined text-on-surface-variant">add_a_photo</span>
                <span class="text-[10px] uppercase font-bold text-on-surface-variant">Tambah Foto</span>
                <input type="file" name="foto[]" multiple accept="image/*" class="hidden"
                       onchange="previewNewFotos(this)"/>
            </label>
            <div id="new-foto-preview" class="grid grid-cols-3 gap-2 mt-3 hidden"></div>
            <p class="text-[11px] text-on-surface-variant mt-2">Foto baru akan ditambahkan ke foto yang sudah ada.</p>
        </div>
    </div>

    <!-- Tanda Tangan -->
    <div class="bg-surface-container-lowest border border-surface-variant">
        <div class="p-4 border-b border-surface-variant bg-surface-container-low">
            <span class="font-label-caps text-label-caps text-on-surface font-bold">TANDA TANGAN</span>
            <p class="text-[11px] text-on-surface-variant mt-1">Upload untuk mengganti tanda tangan yang ada.</p>
        </div>
        <div class="p-4 space-y-4">
            <!-- TTD Dibuat Oleh -->
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant text-[10px]">DIBUAT OLEH (Admin)</label>
                @if($laporan->ttd_dibuat_path)
                <img src="{{ asset('storage/' . $laporan->ttd_dibuat_path) }}"
                     class="max-h-16 object-contain border border-outline-variant rounded mb-2" alt="TTD Dibuat"/>
                @endif
                <label class="border border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 p-3 hover:bg-surface-container-low cursor-pointer w-full rounded" id="ttd-dibuat-label">
                    <span class="material-symbols-outlined text-on-surface-variant" id="ttd-dibuat-icon">draw</span>
                    <span class="text-[10px] font-bold text-on-surface-variant" id="ttd-dibuat-text">Klik untuk ganti TTD</span>
                    <img id="ttd-dibuat-preview" class="hidden max-h-16 object-contain mt-2" alt="Preview TTD Dibuat"/>
                    <input type="file" name="ttd_dibuat" accept="image/*" class="hidden"
                           onchange="previewTTD(this, 'ttd-dibuat-preview', 'ttd-dibuat-text', 'ttd-dibuat-icon')"/>
                </label>
            </div>
            <!-- TTD Diperiksa -->
            <div class="space-y-2">
                <label class="font-label-caps text-label-caps text-on-surface-variant text-[10px]">DIPERIKSA OLEH</label>
                <input name="diperiksa_oleh" class="w-full custom-input text-sm"
                       value="{{ $laporan->diperiksa_oleh }}" placeholder="Nama pemeriksa"/>
                @if($laporan->ttd_diperiksa_path)
                <img src="{{ asset('storage/' . $laporan->ttd_diperiksa_path) }}"
                     class="max-h-16 object-contain border border-outline-variant rounded mb-2" alt="TTD Diperiksa"/>
                @endif
                <label class="border border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 p-3 hover:bg-surface-container-low cursor-pointer w-full rounded" id="ttd-diperiksa-label">
                    <span class="material-symbols-outlined text-on-surface-variant" id="ttd-diperiksa-icon">draw</span>
                    <span class="text-[10px] font-bold text-on-surface-variant" id="ttd-diperiksa-text">Klik untuk ganti TTD</span>
                    <img id="ttd-diperiksa-preview" class="hidden max-h-16 object-contain mt-2" alt="Preview TTD Diperiksa"/>
                    <input type="file" name="ttd_diperiksa" accept="image/*" class="hidden"
                           onchange="previewTTD(this, 'ttd-diperiksa-preview', 'ttd-diperiksa-text', 'ttd-diperiksa-icon')"/>
                </label>
            </div>
        </div>
    </div>

</div><!-- end right column -->
</section>

<!-- Final Actions -->
<div class="flex justify-end gap-3 pt-4">
    <a href="{{ route('laporan.show', $laporan) }}"
       class="px-8 py-3 border border-outline-variant font-bold hover:bg-surface-container-low transition-all">BATAL</a>
    <button type="submit"
            class="px-8 py-3 bg-primary text-on-primary font-bold hover:bg-black/80 active:scale-95 transition-all">
        SIMPAN PERUBAHAN
    </button>
</div>

</form>
</div>

<script>
// ── Pre-existing data dari server ───────────────────────────────
const existingTenagaKerja = @json($laporan->tenaga_kerja ?? []);
const existingBahan       = @json($laporan->bahan ?? []);
const existingPeralatan   = @json($laporan->peralatan ?? []);
const existingPekerjaan   = @json($laporan->pekerjaan ?? []);
const materialOptions     = @json($barangs->map(fn ($b) => ['nama' => $b->nama, 'satuan' => $b->satuan])->values());

let reportRowIndexes = { workers: 0, materials: 0, tools: 0, works: 0 };
const inputClass = 'w-full custom-input';

function addReportRow(type, prefill = {}) {
    const index = reportRowIndexes[type]++;
    const target = document.getElementById(`${type}-rows`);
    const row = document.createElement('div');
    row.className = 'grid grid-cols-1 md:grid-cols-12 gap-2 items-end border-b border-outline-variant pb-3';

    if (type === 'workers') {
        row.innerHTML = `<input class="${inputClass} md:col-span-9" name="tenaga_kerja[${index}][jabatan]"
            placeholder="Jabatan / keahlian" value="${escHtml(prefill.jabatan || '')}">
            <input class="${inputClass} md:col-span-2" type="number" min="0"
            name="tenaga_kerja[${index}][jumlah]" placeholder="Jumlah" value="${escHtml(prefill.jumlah || '')}">
            <button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
    }

    if (type === 'materials') {
        const opts = materialOptions.length
            ? materialOptions.map(m => `<option value="${escHtml(m.nama)}" data-satuan="${escHtml(m.satuan || '')}"
                ${prefill.nama === m.nama ? 'selected' : ''}>${escHtml(m.nama)}</option>`).join('')
            : '<option value="">Belum ada barang terdaftar</option>';
        row.innerHTML = `<select class="${inputClass} md:col-span-5" name="bahan[${index}][nama]">
            <option value="">Pilih material (opsional)</option>${opts}</select>
            <select class="${inputClass} md:col-span-4" name="bahan[${index}][status]">
            <option value="">Status penerimaan</option>
            <option value="Diterima" ${prefill.status === 'Diterima' ? 'selected' : ''}>Diterima ✓</option>
            <option value="Ditolak" ${prefill.status === 'Ditolak' ? 'selected' : ''}>Ditolak</option>
            <option value="Tidak Ada" ${prefill.status === 'Tidak Ada' ? 'selected' : ''}>Tidak ada di daftar</option>
            </select>
            <input class="${inputClass} md:col-span-2" name="bahan[${index}][satuan]"
            placeholder="Satuan" readonly value="${escHtml(prefill.satuan || '')}">
            <button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
        const sel = row.querySelector(`select[name="bahan[${index}][nama]"]`);
        const inp = row.querySelector(`input[name="bahan[${index}][satuan]"]`);
        sel?.addEventListener('change', () => { inp.value = sel.selectedOptions[0]?.dataset.satuan || ''; });
    }

    if (type === 'tools') {
        row.innerHTML = `<input class="${inputClass} md:col-span-9" name="peralatan[${index}][nama]"
            placeholder="Nama alat" value="${escHtml(prefill.nama || '')}">
            <input class="${inputClass} md:col-span-2" type="number" min="0"
            name="peralatan[${index}][jumlah]" placeholder="Jumlah" value="${escHtml(prefill.jumlah || '')}">
            <button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
    }

    if (type === 'works') {
        // Foto yang sudah ada ditampilkan sebagai preview (tidak bisa dikirim ulang, tapi info)
        const existingFotoHtml = (prefill.foto && prefill.foto.length)
            ? `<div class="md:col-span-12 flex gap-2 flex-wrap mb-1">
                ${prefill.foto.map(f => `<img src="/storage/${escHtml(f)}" class="h-12 w-12 object-cover rounded border border-outline-variant" title="Foto sudah ada"/>`).join('')}
                <span class="text-[10px] text-on-surface-variant self-center">Foto sudah ada (tidak berubah kecuali upload baru)</span>
              </div>`
            : '';
        row.innerHTML = `${existingFotoHtml}
            <input class="${inputClass} md:col-span-5" name="pekerjaan[${index}][uraian]"
            placeholder="Pekerjaan yang dilakukan" value="${escHtml(prefill.uraian || '')}">
            <input class="${inputClass} md:col-span-4" name="pekerjaan[${index}][hasil]"
            placeholder="Hasil / keterangan" value="${escHtml(prefill.hasil || '')}">
            <input class="${inputClass} md:col-span-2" type="file" name="pekerjaan[${index}][foto][]"
            accept="image/*" multiple>
            <button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
    }

    target.appendChild(row);
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Pre-fill dari data yang sudah ada
existingTenagaKerja.forEach(row => addReportRow('workers', row));
existingBahan.forEach(row       => addReportRow('materials', row));
existingPeralatan.forEach(row   => addReportRow('tools', row));
existingPekerjaan.forEach(row   => addReportRow('works', row));

// Tambah baris kosong kalau data kosong
if (!existingTenagaKerja.length) addReportRow('workers');
if (!existingBahan.length)       addReportRow('materials');
if (!existingPeralatan.length)   addReportRow('tools');
if (!existingPekerjaan.length)   addReportRow('works');

// ── Preview foto baru ──────────────────────────────────────────
function previewNewFotos(input) {
    const container = document.getElementById('new-foto-preview');
    container.innerHTML = '';
    if (!input.files.length) { container.classList.add('hidden'); return; }
    container.classList.remove('hidden');
    Array.from(input.files).forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'aspect-square object-cover rounded border border-outline-variant w-full';
        container.appendChild(img);
    });
}

// ── Preview TTD ────────────────────────────────────────────────
function previewTTD(input, previewId, textId, iconId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById(previewId);
        img.src = e.target.result;
        img.classList.remove('hidden');
        document.getElementById(textId).textContent = file.name;
        document.getElementById(iconId).classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

// ── Hapus foto (toggle visual) ─────────────────────────────────
document.querySelectorAll('input[name="hapus_foto[]"]').forEach(cb => {
    cb.addEventListener('change', function() {
        const imgEl = this.closest('.group')?.querySelector('img');
        if (imgEl) imgEl.style.opacity = this.checked ? '0.3' : '1';
        const icon = this.nextElementSibling;
        if (icon) icon.textContent = this.checked ? 'delete_forever' : 'delete';
    });
});
</script>
@endsection
