@extends('layouts.app')

@section('title', 'Progress Pekerjaan')
@section('page-title', 'Progress Pekerjaan')
@section('back-url', route('proyek.show', $proyek))

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-4">
        <div>
            <nav class="flex gap-2 text-on-surface-variant font-label-caps text-label-caps mb-2">
                <a href="{{ route('proyek.index') }}" class="hover:text-primary">PROYEK</a>
                <span>/</span>
                <a href="{{ route('proyek.show', $proyek) }}" class="hover:text-primary">{{ strtoupper($proyek->nama) }}</a>
                <span>/</span>
                <span class="text-primary">PROGRESS</span>
            </nav>
            <h2 class="font-headline-md text-headline-md text-primary">{{ $proyek->nama }}</h2>
            <p class="text-sm text-on-surface-variant mt-1">
                <span id="total-label">{{ $updates->count() }}</span> minggu data tercatat
            </p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="{{ route('progress.kurva-s', $proyek) }}"
               class="px-4 py-2 bg-primary text-white font-bold flex items-center gap-2 hover:bg-neutral-800 transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">show_chart</span>LIHAT KURVA S
            </a>
            @can('manage-progress')
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false"
                        class="px-4 py-2 border border-outline-variant text-sm font-bold flex items-center gap-2 hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm">download</span>EXPORT
                    <span class="material-symbols-outlined text-[16px]">expand_more</span>
                </button>
                <div x-show="open" x-transition
                     class="absolute right-0 top-full mt-1 z-30 bg-white border border-outline-variant rounded-lg shadow-lg min-w-[180px] py-1">
                    <a href="{{ route('progress.export', $proyek) }}"
                       class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors">
                        <span class="material-symbols-outlined text-sm text-green-600">table_view</span> Excel (.xlsx)
                    </a>
                    <a href="{{ route('progress.pdf', $proyek) }}"
                       class="flex items-center gap-2 px-4 py-3 text-sm hover:bg-surface-container-low transition-colors border-t border-outline-variant">
                        <span class="material-symbols-outlined text-sm text-red-600">picture_as_pdf</span> PDF
                    </a>
                </div>
            </div>
            <form method="POST" action="{{ route('progress.import', $proyek) }}" enctype="multipart/form-data">
                @csrf
                <label class="px-4 py-2 border border-outline-variant text-sm font-bold flex items-center gap-2 cursor-pointer hover:bg-surface-container-low transition-colors">
                    <span class="material-symbols-outlined text-sm">upload_file</span>IMPORT XLSX
                    <input type="file" name="file" accept=".xlsx,.xls" class="hidden" onchange="this.form.submit()" required>
                </label>
            </form>
            <button onclick="toggleForm()"
                    class="px-4 py-2 border border-primary text-primary font-bold flex items-center gap-2 hover:bg-primary hover:text-white transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">add</span>TAMBAH DATA
            </button>
            @endcan
        </div>
    </div>

    {{-- Toast Notifikasi --}}
    <div id="toast" class="hidden fixed top-6 right-6 z-50 px-5 py-3 rounded-lg shadow-lg text-white text-sm font-bold transition-all"></div>

    {{-- Form Input --}}
    @can('manage-progress')
    <div id="form-panel" class="hidden mb-6 bg-surface-container-low border border-outline-variant p-6 rounded-lg">
        <h4 id="form-title" class="font-bold text-sm mb-4 text-on-surface">Tambah Data Progress</h4>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Tanggal</label>
                <input type="date" id="f-tanggal"
                       class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm"
                       value="{{ now()->toDateString() }}"/>
            </div>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Rencana (%)</label>
                <input type="number" min="0" max="100" step="0.01" id="f-rencana"
                       class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm"
                       placeholder="0.00"/>
            </div>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Realisasi (%)</label>
                <input type="number" min="0" max="100" step="0.01" id="f-realisasi"
                       class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm"
                       placeholder="0.00"/>
            </div>
            <div>
                <label class="block text-xs font-bold text-on-surface-variant uppercase mb-1">Keterangan</label>
                <input type="text" id="f-keterangan"
                       class="w-full px-3 py-2 bg-white border border-outline-variant rounded text-sm"
                       placeholder="Opsional"/>
            </div>
            <div class="md:col-span-4 flex gap-2 items-center">
                <button id="btn-submit" onclick="submitProgress()"
                        class="px-5 py-2 bg-primary text-white text-sm font-bold rounded hover:bg-neutral-800 transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">save</span>
                    <span id="btn-submit-label">Simpan Data</span>
                </button>
                <button id="btn-cancel" onclick="cancelEdit()"
                        class="hidden px-4 py-2 border border-outline-variant rounded text-sm hover:bg-surface-container-low transition-colors">
                    Batal Edit
                </button>
                <button onclick="toggleForm(false)"
                        class="px-4 py-2 border border-outline-variant rounded text-sm hover:bg-surface-container-low transition-colors">
                    Tutup
                </button>
                <span id="form-loading" class="hidden text-sm text-on-surface-variant">Menyimpan...</span>
            </div>
        </div>
    </div>
    @endcan

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-surface-container-lowest border border-surface-variant p-4">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">REALISASI</p>
            <p class="text-2xl font-bold text-primary" id="card-realisasi">{{ number_format($updates->last()?->realisasi_percent ?? 0, 2) }}%</p>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant p-4">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">RENCANA</p>
            <p class="text-2xl font-bold text-on-surface" id="card-rencana">{{ number_format($updates->last()?->rencana_percent ?? 0, 2) }}%</p>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant p-4">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">DEVIASI</p>
            <p class="text-2xl font-bold" id="card-deviasi">
                @php $dev0 = ($updates->last()?->realisasi_percent ?? 0) - ($updates->last()?->rencana_percent ?? 0); @endphp
                {{ $dev0 >= 0 ? '+' : '' }}{{ number_format($dev0, 2) }}%
            </p>
        </div>
        <div class="bg-surface-container-lowest border border-surface-variant p-4">
            <p class="font-label-caps text-label-caps text-on-surface-variant mb-2">TOTAL DATA</p>
            <p class="text-2xl font-bold text-primary" id="card-total">{{ $updates->count() }}</p>
            <p class="text-xs text-on-surface-variant">minggu</p>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="bg-surface-container-lowest border border-surface-variant overflow-hidden">
        <div class="p-5 border-b border-surface-variant flex items-center justify-between">
            <h3 class="font-bold text-on-surface">Data Progress Mingguan</h3>
            <div id="table-loading" class="hidden text-sm text-on-surface-variant flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] animate-spin">refresh</span> Memuat...
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-surface-container-low">
                    <tr>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant">MINGGU</th>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant">PERIODE</th>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">TARGET (%)</th>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">REALISASI (%)</th>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant text-right">DEVIASI</th>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant text-center">STATUS</th>
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant">KETERANGAN</th>
                        @can('manage-progress')
                        <th class="px-5 py-4 font-label-caps text-label-caps text-on-surface-variant text-center">AKSI</th>
                        @endcan
                    </tr>
                </thead>
                <tbody id="progress-tbody" class="divide-y divide-surface-container-low">
                    {{-- diisi JS --}}
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
const DATA_URL    = "{{ route('progress.data', $proyek) }}";
const STORE_URL   = "{{ route('progress.store', $proyek) }}";
const CSRF        = "{{ csrf_token() }}";
const CAN_MANAGE  = {{ auth()->user()->can('manage-progress') ? 'true' : 'false' }};

let allUpdates   = [];
let editingId    = null;
let editUrl      = null;

// ── Fetch data dari server ────────────────────────────────────────
async function loadData() {
    document.getElementById('table-loading').classList.remove('hidden');
    try {
        const res  = await fetch(DATA_URL, { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        allUpdates = json.updates;
        renderTable();
        renderCards();
    } finally {
        document.getElementById('table-loading').classList.add('hidden');
    }
}

// ── Render tabel ─────────────────────────────────────────────────
function renderTable() {
    const tbody = document.getElementById('progress-tbody');
    const total = allUpdates.length;

    if (total === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="px-5 py-12 text-center text-on-surface-variant">
            Belum ada data progress. Klik <strong>TAMBAH DATA</strong> untuk mulai.</td></tr>`;
        document.getElementById('total-label').textContent = 0;
        return;
    }

    const reversed = [...allUpdates].reverse();
    tbody.innerHTML = reversed.map((u, i) => {
        const dev    = u.realisasi_percent - u.rencana_percent;
        const devStr = (dev >= 0 ? '+' : '') + dev.toFixed(2) + '%';
        const devClass = dev < 0 ? 'text-error' : 'text-emerald-600';
        const statusLabel = dev < -2 ? 'DELAYED' : (dev < 0 ? 'WARNING' : 'ON TRACK');
        const statusClass = dev < -2
            ? 'bg-red-100 text-red-700'
            : (dev < 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');

        const aksiCol = CAN_MANAGE ? `
            <td class="px-5 py-4 text-center">
                <div class="flex items-center justify-center gap-1">
                    <button onclick="editRow(${JSON.stringify(u).replace(/"/g, '&quot;')})"
                            class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg text-on-surface-variant hover:border-primary hover:text-primary hover:bg-primary/10 transition-all" title="Edit">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                    </button>
                    <button onclick="deleteRow('${u.delete_url}', ${u.id})"
                            class="inline-flex items-center justify-center w-8 h-8 border border-outline-variant rounded-lg text-on-surface-variant hover:border-error hover:text-error hover:bg-error/10 transition-all" title="Hapus">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </div>
            </td>` : '';

        return `
        <tr class="hover:bg-surface-container-low transition-colors" id="row-${u.id}">
            <td class="px-5 py-4 font-bold text-primary">Minggu ${total - i}</td>
            <td class="px-5 py-4 text-sm text-on-surface-variant whitespace-nowrap">${u.tanggal_label}</td>
            <td class="px-5 py-4 text-right font-mono">${u.rencana_percent.toFixed(2)}%</td>
            <td class="px-5 py-4 text-right font-mono font-bold">${u.realisasi_percent.toFixed(2)}%</td>
            <td class="px-5 py-4 text-right font-mono ${devClass}">${devStr}</td>
            <td class="px-5 py-4 text-center">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold ${statusClass}">${statusLabel}</span>
            </td>
            <td class="px-5 py-4 text-sm text-on-surface-variant">${u.keterangan || '-'}</td>
            ${aksiCol}
        </tr>`;
    }).join('');

    document.getElementById('total-label').textContent = total;
}

// ── Render summary cards ──────────────────────────────────────────
function renderCards() {
    const last    = allUpdates[allUpdates.length - 1];
    const real    = last ? last.realisasi_percent : 0;
    const ren     = last ? last.rencana_percent   : 0;
    const dev     = real - ren;
    const devStr  = (dev >= 0 ? '+' : '') + dev.toFixed(2) + '%';
    const devEl   = document.getElementById('card-deviasi');

    document.getElementById('card-realisasi').textContent = real.toFixed(2) + '%';
    document.getElementById('card-rencana').textContent   = ren.toFixed(2)  + '%';
    devEl.textContent   = devStr;
    devEl.className     = 'text-2xl font-bold ' + (dev < 0 ? 'text-error' : 'text-emerald-600');
    document.getElementById('card-total').textContent     = allUpdates.length;
}

// ── Submit (store / update) ───────────────────────────────────────
async function submitProgress() {
    const tanggal   = document.getElementById('f-tanggal').value;
    const rencana   = document.getElementById('f-rencana').value;
    const realisasi = document.getElementById('f-realisasi').value;
    const keterangan = document.getElementById('f-keterangan').value;

    if (!tanggal || rencana === '' || realisasi === '') {
        showToast('Tanggal, Rencana, dan Realisasi wajib diisi.', 'error');
        return;
    }

    const url    = editingId ? editUrl : STORE_URL;
    const method = editingId ? 'PUT'   : 'POST';

    document.getElementById('form-loading').classList.remove('hidden');
    document.getElementById('btn-submit').disabled = true;

    try {
        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF,
            },
            body: JSON.stringify({ tanggal, rencana_percent: rencana, realisasi_percent: realisasi, keterangan }),
        });

        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal menyimpan.');

        showToast(json.message, 'success');
        cancelEdit();
        await loadData();
    } catch (e) {
        showToast(e.message, 'error');
    } finally {
        document.getElementById('form-loading').classList.add('hidden');
        document.getElementById('btn-submit').disabled = false;
    }
}

// ── Edit row ──────────────────────────────────────────────────────
function editRow(u) {
    editingId = u.id;
    editUrl   = u.update_url;

    document.getElementById('f-tanggal').value    = u.tanggal;
    document.getElementById('f-rencana').value    = u.rencana_percent;
    document.getElementById('f-realisasi').value  = u.realisasi_percent;
    document.getElementById('f-keterangan').value = u.keterangan || '';

    document.getElementById('form-title').textContent        = 'Edit Data Progress';
    document.getElementById('btn-submit-label').textContent  = 'Simpan Perubahan';
    document.getElementById('btn-cancel').classList.remove('hidden');

    toggleForm(true);
    document.getElementById('form-panel').scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// ── Cancel edit ───────────────────────────────────────────────────
function cancelEdit() {
    editingId = null;
    editUrl   = null;
    document.getElementById('f-tanggal').value    = '{{ now()->toDateString() }}';
    document.getElementById('f-rencana').value    = '';
    document.getElementById('f-realisasi').value  = '';
    document.getElementById('f-keterangan').value = '';
    document.getElementById('form-title').textContent       = 'Tambah Data Progress';
    document.getElementById('btn-submit-label').textContent = 'Simpan Data';
    document.getElementById('btn-cancel').classList.add('hidden');
}

// ── Delete row ────────────────────────────────────────────────────
async function deleteRow(url, id) {
    if (!confirm('Hapus data minggu ini?')) return;
    try {
        const res = await fetch(url, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Gagal menghapus.');
        showToast(json.message, 'success');
        await loadData();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

// ── Toggle form panel ─────────────────────────────────────────────
function toggleForm(show) {
    const panel = document.getElementById('form-panel');
    if (show === undefined) {
        panel.classList.toggle('hidden');
    } else {
        panel.classList.toggle('hidden', !show);
    }
}

// ── Toast ─────────────────────────────────────────────────────────
let toastTimer;
function showToast(msg, type = 'success') {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.className = 'fixed top-6 right-6 z-50 px-5 py-3 rounded-lg shadow-lg text-white text-sm font-bold transition-all '
        + (type === 'success' ? 'bg-emerald-600' : 'bg-red-600');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.add('hidden'), 3000);
}

// ── Init ──────────────────────────────────────────────────────────
loadData();
</script>
@endsection
