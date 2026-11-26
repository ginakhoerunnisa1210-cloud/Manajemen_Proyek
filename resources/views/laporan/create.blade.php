@extends('layouts.app')

@section('title', 'Buat Laporan Harian')
@section('page-title', 'Laporan Harian')
@section('back-url', route('laporan.index'))

@section('content')
<div class="p-container-padding-mobile md:p-container-padding-desktop max-w-7xl mx-auto space-y-8">
<!-- Header Actions -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-4">
<div>
<h3 class="font-display-lg text-display-lg text-primary">Buat Laporan Baru</h3>
<p class="text-on-surface-variant">Dokumentasikan kemajuan pekerjaan hari ini secara mendetail.</p>
</div>
</section>

<form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data">
@csrf
<!-- Bento Form Grid -->
<section class="grid grid-cols-1 md:grid-cols-12 gap-grid-gutter">
<!-- Left Column: Basic Info & Activity -->
<div class="md:col-span-8 space-y-grid-gutter">
<!-- Basic Stats Card -->
<div class="bg-surface-container-lowest p-6 border border-surface-variant shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-6">
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">PROYEK</label>
<select name="proyek_id" class="w-full custom-input" required>
    <option value="">Pilih proyek</option>
    @foreach($proyeks as $p)
        <option value="{{ $p->id }}">{{ $p->nama }}</option>
    @endforeach
</select>
@if($proyeks->isEmpty())
    <p class="text-xs text-error mt-2">Belum ada proyek. Tambahkan proyek terlebih dahulu dari menu Proyek.</p>
@endif
</div>
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">TANGGAL</label>
<input class="w-full custom-input" type="date" name="tanggal" value="{{ now()->toDateString() }}" required/>
</div>
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">CUACA</label>
<select class="w-full custom-input" name="cuaca">
<option>Cerah</option>
<option>Berawan</option>
<option>Hujan Ringan</option>
<option>Hujan Lebat</option>
</select>
</div>
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">JUMLAH PEKERJA</label>
<div class="relative">
<input class="w-full custom-input" placeholder="0" type="number" name="jumlah_tenaga_kerja" min="0"/>
<span class="absolute right-3 top-3 text-body-sm text-on-surface-variant">Orang</span>
</div>
</div>
</div>
<!-- Detail lapangan -->
<section class="space-y-6">
<div class="bg-surface-container-lowest border border-surface-variant p-6">
<div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
<h3 class="font-label-caps text-label-caps font-bold">1. TENAGA KERJA</h3>
<button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('workers')">+ Tambah Baris</button>
</div>
<div id="workers-rows" class="space-y-2"></div>
</div>
<div class="bg-surface-container-lowest border border-surface-variant p-6">
<div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
<h3 class="font-label-caps text-label-caps font-bold">2. BAHAN / MATERIAL</h3>
<button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('materials')">+ Tambah Baris</button>
</div>
<div id="materials-rows" class="space-y-2"></div>
</div>
<div class="bg-surface-container-lowest border border-surface-variant p-6">
<div class="flex justify-between items-center border-b border-surface-variant pb-3 mb-4">
<h3 class="font-label-caps text-label-caps font-bold">3. ALAT / PERALATAN</h3>
<button type="button" class="text-primary text-sm font-bold" onclick="addReportRow('tools')">+ Tambah Baris</button>
</div>
<div id="tools-rows" class="space-y-2"></div>
</div>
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
<div class="p-4 border-b border-surface-variant bg-surface-container-low flex justify-between items-center">
<span class="font-label-caps text-label-caps text-on-surface font-bold">AKTIVITAS PEKERJAAN</span>
</div>
<div class="p-6 space-y-4">
<textarea class="w-full custom-input h-32" name="progress_hari_ini" placeholder="Deskripsikan pekerjaan yang dilakukan hari ini..."></textarea>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">KENDALA LAPANGAN</label>
<textarea class="w-full custom-input h-24" name="kendala" placeholder="Sebutkan kendala jika ada..."></textarea>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">PEKERJAAN YANG DIPERIKSA</label>
<textarea class="w-full custom-input h-24" name="pekerjaan_diperiksa"></textarea>
</div>
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">INSTRUKSI YANG DIBERIKAN</label>
<textarea class="w-full custom-input h-24" name="instruksi"></textarea>
</div>
</div>
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant">CATATAN / TINDAK LANJUT</label>
<textarea class="w-full custom-input h-24" name="catatan" placeholder="Langkah yang diambil..."></textarea>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column: Documentation -->
<div class="md:col-span-4 space-y-grid-gutter">
<!-- Documentation Card -->
<div class="bg-surface-container-lowest border border-surface-variant">
<div class="p-4 border-b border-surface-variant bg-surface-container-low flex justify-between items-center">
<span class="font-label-caps text-label-caps text-on-surface font-bold">DOKUMENTASI</span>
</div>
<div class="p-4">
<label class="aspect-square border border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 hover:bg-surface-container-low transition-colors cursor-pointer w-full">
<span class="material-symbols-outlined text-on-surface-variant">add_a_photo</span>
<span class="text-[10px] uppercase font-bold text-on-surface-variant">Unggah Foto (bisa multiple)</span>
<input type="file" name="foto[]" multiple accept="image/*" class="hidden"/>
</label>
<p class="text-[11px] text-on-surface-variant mt-2">Maks. 5MB per foto. Bisa pilih beberapa file sekaligus.</p>
</div>
</div>

<!-- Tanda Tangan -->
<div class="bg-surface-container-lowest border border-surface-variant">
<div class="p-4 border-b border-surface-variant bg-surface-container-low">
<span class="font-label-caps text-label-caps text-on-surface font-bold">TANDA TANGAN</span>
<p class="text-[11px] text-on-surface-variant mt-1">Upload foto tanda tangan (PNG/JPG transparan lebih bagus).</p>
</div>
<div class="p-4 space-y-4">
    <!-- TTD Dibuat Oleh -->
    <div class="space-y-2">
        <label class="font-label-caps text-label-caps text-on-surface-variant text-[10px]">DIBUAT OLEH (Admin)</label>
        <label class="border border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 p-4 hover:bg-surface-container-low transition-colors cursor-pointer w-full rounded" id="ttd-dibuat-label">
            <span class="material-symbols-outlined text-on-surface-variant" id="ttd-dibuat-icon">draw</span>
            <span class="text-[10px] font-bold text-on-surface-variant" id="ttd-dibuat-text">Klik untuk upload TTD</span>
            <img id="ttd-dibuat-preview" class="hidden max-h-20 object-contain mt-2" alt="Preview TTD Dibuat"/>
            <input type="file" name="ttd_dibuat" accept="image/*" class="hidden"
                   onchange="previewTTD(this, 'ttd-dibuat-preview', 'ttd-dibuat-text', 'ttd-dibuat-icon')"/>
        </label>
    </div>
    <!-- TTD Diperiksa Oleh -->
    <div class="space-y-2">
        <label class="font-label-caps text-label-caps text-on-surface-variant text-[10px]">DIPERIKSA OLEH</label>
        <input name="diperiksa_oleh" class="w-full custom-input text-sm" placeholder="Nama pemeriksa (Project Manager)"/>
        <label class="border border-dashed border-outline-variant flex flex-col items-center justify-center gap-1 p-4 hover:bg-surface-container-low transition-colors cursor-pointer w-full rounded mt-1" id="ttd-diperiksa-label">
            <span class="material-symbols-outlined text-on-surface-variant" id="ttd-diperiksa-icon">draw</span>
            <span class="text-[10px] font-bold text-on-surface-variant" id="ttd-diperiksa-text">Klik untuk upload TTD</span>
            <img id="ttd-diperiksa-preview" class="hidden max-h-20 object-contain mt-2" alt="Preview TTD Diperiksa"/>
            <input type="file" name="ttd_diperiksa" accept="image/*" class="hidden"
                   onchange="previewTTD(this, 'ttd-diperiksa-preview', 'ttd-diperiksa-text', 'ttd-diperiksa-icon')"/>
        </label>
    </div>
</div>
</div>

<div class="bg-surface-container-low border border-outline-variant p-4 text-body-sm text-on-surface-variant">
    <p class="font-bold mb-1">Lampiran pekerjaan:</p>
    <p>Setiap baris pekerjaan dapat memiliki satu atau beberapa foto dokumentasi. Foto juga tetap bisa ditambahkan pada kotak dokumentasi umum.</p>
</div>
</div>
</section>
<!-- Final Form Actions -->
<div class="flex justify-end gap-3 pt-4">
<button type="submit" class="px-8 py-3 bg-primary text-on-primary font-bold hover:bg-black/80 active:scale-95 transition-all">
                    SIMPAN LAPORAN
                </button>
</div>
</form>
</div>
<script>
let reportRowIndexes = { workers: 0, materials: 0, tools: 0, works: 0 };
const materialOptions = @json($barangs->map(fn ($barang) => ['nama' => $barang->nama, 'satuan' => $barang->satuan])->values());
const inputClass = 'w-full custom-input';
function addReportRow(type) {
    const index = reportRowIndexes[type]++;
    const target = document.getElementById(`${type}-rows`);
    const row = document.createElement('div');
    row.className = 'grid grid-cols-1 md:grid-cols-12 gap-2 items-end border-b border-outline-variant pb-3';
    if (type === 'workers') row.innerHTML = `<input class="${inputClass} md:col-span-9" name="tenaga_kerja[${index}][jabatan]" placeholder="Jabatan / keahlian"><input class="${inputClass} md:col-span-2" type="number" min="0" name="tenaga_kerja[${index}][jumlah]" placeholder="Jumlah"><button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
    if (type === 'materials') {
        const options = materialOptions.length
            ? materialOptions.map((material) => `<option value="${material.nama}" data-satuan="${material.satuan || ''}">${material.nama}</option>`).join('')
            : '<option value="">Belum ada barang terdaftar</option>';
        row.innerHTML = `<select class="${inputClass} md:col-span-5" name="bahan[${index}][nama]"><option value="">Pilih material (opsional)</option>${options}</select><select class="${inputClass} md:col-span-4" name="bahan[${index}][status]"><option value="">Status penerimaan</option><option value="Diterima">Diterima &#10003;</option><option value="Ditolak">Ditolak</option><option value="Tidak Ada">Tidak ada di daftar</option></select><input class="${inputClass} md:col-span-2" name="bahan[${index}][satuan]" placeholder="Satuan" readonly><button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
        const materialSelect = row.querySelector(`select[name="bahan[${index}][nama]"]`);
        const unitInput = row.querySelector(`input[name="bahan[${index}][satuan]"]`);
        materialSelect?.addEventListener('change', () => { unitInput.value = materialSelect.selectedOptions[0]?.dataset.satuan || ''; });
    }
    if (type === 'tools') row.innerHTML = `<input class="${inputClass} md:col-span-9" name="peralatan[${index}][nama]" placeholder="Nama alat"><input class="${inputClass} md:col-span-2" type="number" min="0" name="peralatan[${index}][jumlah]" placeholder="Jumlah"><button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
    if (type === 'works') row.innerHTML = `<input class="${inputClass} md:col-span-5" name="pekerjaan[${index}][uraian]" placeholder="Pekerjaan yang dilakukan"><input class="${inputClass} md:col-span-4" name="pekerjaan[${index}][hasil]" placeholder="Hasil / keterangan"><input class="${inputClass} md:col-span-2" type="file" name="pekerjaan[${index}][foto][]" accept="image/*" multiple><button type="button" class="text-error pb-2" onclick="this.parentElement.remove()">Hapus</button>`;
    target.appendChild(row);
}
addReportRow('workers'); addReportRow('materials'); addReportRow('tools'); addReportRow('works');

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
</script>
@endsection
