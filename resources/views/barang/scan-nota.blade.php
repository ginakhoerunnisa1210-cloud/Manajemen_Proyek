@extends('layouts.app')

@section('title', 'Scan Nota Barang')
@section('page-title', 'Barang / Gudang')
@section('back-url', route('barang.index'))

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="font-headline-sm text-headline-sm">Scan Nota / Input Manual</h2>
            <p class="text-sm text-on-surface-variant mt-1">Upload foto nota lalu isi form di sebelah kanan. OCR opsional untuk bantu baca otomatis.</p>
        </div>
        <a href="{{ route('barang.index') }}" class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg text-sm hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('barang.scan-nota.store') }}" enctype="multipart/form-data" id="form-scan-nota">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- KIRI: Upload & Preview Foto Nota --}}
            <div class="space-y-4">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between">
                        <h3 class="font-label-caps text-[11px] text-on-surface-variant">FOTO NOTA</h3>
                        <button type="button" id="btn-ocr"
                                class="hidden items-center gap-2 px-3 py-1.5 bg-primary text-white text-sm rounded-lg hover:bg-black transition-colors"
                                onclick="jalankanOCR()">
                            <span class="material-symbols-outlined text-[16px]">document_scanner</span> Scan OCR
                        </button>
                    </div>
                    <div class="p-5">
                        {{-- Upload area --}}
                        <label id="upload-label"
                               class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-outline-variant rounded-xl cursor-pointer hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-[48px] text-on-surface-variant mb-2">receipt_long</span>
                            <p class="text-sm font-semibold text-on-surface-variant">Klik untuk upload foto nota</p>
                            <p class="text-xs text-on-surface-variant mt-1">JPG, PNG — maks. 5MB</p>
                            <input type="file" name="foto_nota" id="foto-nota-input" accept="image/*" class="hidden"
                                   onchange="previewNota(this)"/>
                        </label>
                        {{-- Preview gambar --}}
                        <div id="foto-preview-wrap" class="hidden">
                            <img id="foto-preview-img" class="w-full rounded-xl border border-outline-variant object-contain max-h-[500px]" alt="Preview Nota"/>
                            <button type="button" onclick="hapusFoto()"
                                    class="mt-2 text-xs text-error hover:underline flex items-center gap-1">
                                <span class="material-symbols-outlined text-[14px]">delete</span> Hapus foto
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Status OCR --}}
                <div id="ocr-status" class="hidden p-4 rounded-xl text-sm"></div>
            </div>

            {{-- KANAN: Form Input --}}
            <div class="space-y-4">
                {{-- Info umum --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
                    <h3 class="font-label-caps text-[11px] text-on-surface-variant">INFO TRANSAKSI</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-on-surface-variant mb-1">Tanggal</label>
                            <input type="date" name="tanggal" id="input-tanggal"
                                   value="{{ now()->toDateString() }}"
                                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm" required/>
                        </div>
                        <div>
                            <label class="block text-xs text-on-surface-variant mb-1">Proyek (opsional)</label>
                            <select name="proyek_id" class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm">
                                <option value="">- Umum -</option>
                                @foreach($proyeks as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-on-surface-variant mb-1">Keterangan / Nama Toko</label>
                        <input type="text" name="keterangan" id="input-keterangan"
                               placeholder="Contoh: Toko Bangunan Maju Jaya"
                               class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm"/>
                    </div>
                </div>

                {{-- Daftar item --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between">
                        <h3 class="font-label-caps text-[11px] text-on-surface-variant">DAFTAR BARANG</h3>
                        <button type="button" onclick="tambahBaris()"
                                class="flex items-center gap-1 text-sm text-primary font-semibold hover:underline">
                            <span class="material-symbols-outlined text-[16px]">add</span> Tambah Baris
                        </button>
                    </div>
                    <div class="p-5 space-y-3" id="items-container">
                        {{-- Baris pertama default --}}
                    </div>
                    <p class="px-5 pb-4 text-xs text-on-surface-variant">Pilih barang dari daftar yang sudah terdaftar. Jenis: masuk atau keluar.</p>
                </div>

                {{-- Tombol simpan --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('barang.index') }}"
                       class="px-5 py-2.5 border border-outline-variant rounded-lg text-sm hover:bg-surface-container-low transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-black transition-colors">
                        Simpan Semua
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('vendor/tesseract/tesseract.min.js') }}"></script>
<script>
const BARANGS = @json($barangs->map(fn($b) => ['id' => $b->id, 'nama' => $b->nama, 'satuan' => $b->satuan])->values());
let itemIndex = 0;

// ── Baris item barang ─────────────────────────────────────────
function tambahBaris(nama = '', jumlah = '', jenis = 'masuk') {
    const i = itemIndex++;
    const opts = BARANGS.map(b =>
        `<option value="${b.id}" ${b.nama.toLowerCase() === nama.toLowerCase() ? 'selected' : ''}>${b.nama}</option>`
    ).join('');

    const div = document.createElement('div');
    div.className = 'grid grid-cols-12 gap-2 items-end pb-3 border-b border-outline-variant last:border-0 last:pb-0';
    div.innerHTML = `
        <div class="col-span-5">
            <label class="block text-xs text-on-surface-variant mb-1">Barang</label>
            <select name="items[${i}][barang_id]" required
                    class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm">
                <option value="">Pilih barang…</option>${opts}
            </select>
        </div>
        <div class="col-span-3">
            <label class="block text-xs text-on-surface-variant mb-1">Jumlah</label>
            <input type="number" step="0.01" min="0.01" name="items[${i}][jumlah]"
                   value="${jumlah}"
                   class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm" required/>
        </div>
        <div class="col-span-3">
            <label class="block text-xs text-on-surface-variant mb-1">Jenis</label>
            <select name="items[${i}][jenis]"
                    class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-sm">
                <option value="masuk" ${jenis === 'masuk' ? 'selected' : ''}>Masuk</option>
                <option value="keluar" ${jenis === 'keluar' ? 'selected' : ''}>Keluar</option>
            </select>
        </div>
        <div class="col-span-1 flex justify-center">
            <button type="button" onclick="this.closest('div.grid').remove()"
                    class="p-1.5 text-error hover:bg-error-container rounded-lg transition-colors mt-5">
                <span class="material-symbols-outlined text-[18px]">delete</span>
            </button>
        </div>`;
    document.getElementById('items-container').appendChild(div);
}

// ── Preview foto nota ─────────────────────────────────────────
function previewNota(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('foto-preview-img').src = e.target.result;
        document.getElementById('upload-label').classList.add('hidden');
        document.getElementById('foto-preview-wrap').classList.remove('hidden');
        document.getElementById('btn-ocr').classList.remove('hidden');
        document.getElementById('btn-ocr').classList.add('flex');
    };
    reader.readAsDataURL(file);
}

function hapusFoto() {
    document.getElementById('foto-nota-input').value = '';
    document.getElementById('foto-preview-img').src = '';
    document.getElementById('foto-preview-wrap').classList.add('hidden');
    document.getElementById('upload-label').classList.remove('hidden');
    document.getElementById('btn-ocr').classList.add('hidden');
    document.getElementById('btn-ocr').classList.remove('flex');
    setOcrStatus('', '');
}

// ── OCR ───────────────────────────────────────────────────────
function setOcrStatus(msg, type) {
    const el = document.getElementById('ocr-status');
    if (!msg) { el.classList.add('hidden'); return; }
    el.classList.remove('hidden', 'bg-amber-50', 'text-amber-800', 'bg-green-50', 'text-green-800', 'bg-red-50', 'text-red-800', 'bg-surface-container-low');
    const map = { warn: ['bg-amber-50','text-amber-800'], success: ['bg-green-50','text-green-800'], error: ['bg-red-50','text-red-800'] };
    (map[type] || ['bg-surface-container-low','text-on-surface']).forEach(c => el.classList.add(c));
    el.textContent = msg;
}

async function jalankanOCR() {
    const file = document.getElementById('foto-nota-input').files[0];
    if (!file) return;

    const btn = document.getElementById('btn-ocr');
    btn.disabled = true;
    btn.textContent = 'Memproses...';
    setOcrStatus('Menjalankan OCR, mohon tunggu...', 'warn');

    try {
        const { data } = await Tesseract.recognize(file, 'ind', {
            workerPath: "{{ asset('vendor/tesseract/worker.min.js') }}",
            corePath:   "{{ asset('vendor/tesseract/tesseract-core.wasm.js') }}",
            langPath:   "{{ asset('vendor/tesseract/lang') }}",
            gzip: true,
        });

        const text = data.text || '';
        const lines = text.split('\n').map(l => l.trim()).filter(Boolean);

        // Coba isi tanggal
        const tglMatch = text.match(/(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})/);
        if (tglMatch) {
            let [_, d, m, y] = tglMatch;
            if (y.length === 2) y = '20' + y;
            d = d.padStart(2,'0'); m = m.padStart(2,'0');
            if (+m <= 12 && +d <= 31) {
                document.getElementById('input-tanggal').value = `${y}-${m}-${d}`;
            }
        }

        // Coba isi nama toko ke keterangan
        const namaToko = lines.find(l => l.length >= 3 && !/^[0-9\W]+$/.test(l)) || '';
        if (namaToko && !document.getElementById('input-keterangan').value) {
            document.getElementById('input-keterangan').value = namaToko;
        }

        // Cocokkan nama barang dari daftar
        let found = 0;
        BARANGS.forEach(b => {
            const pattern = new RegExp(b.nama.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'i');
            if (pattern.test(text)) {
                // Cari angka di dekat nama barang
                const idx = text.toLowerCase().indexOf(b.nama.toLowerCase());
                const surrounding = text.substring(Math.max(0, idx - 20), idx + b.nama.length + 40);
                const angka = surrounding.match(/\d+(?:[.,]\d+)?/g);
                const jumlah = angka ? parseFloat(angka[angka.length - 1].replace(',', '.')) : '';
                tambahBaris(b.nama, jumlah || '', 'masuk');
                found++;
            }
        });

        if (found > 0) {
            setOcrStatus(`OCR selesai. ${found} barang terdeteksi. Periksa & koreksi sebelum simpan.`, 'success');
        } else {
            setOcrStatus('OCR selesai tapi tidak ada barang yang cocok terdeteksi. Isi manual di bawah.', 'warn');
            tambahBaris();
        }

    } catch(e) {
        console.error(e);
        setOcrStatus('OCR gagal. Isi form secara manual.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">document_scanner</span> Scan OCR';
    }
}

// Baris default saat load
tambahBaris();
</script>
@endsection
