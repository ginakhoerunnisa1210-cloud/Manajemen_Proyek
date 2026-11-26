@extends('layouts.app')

@section('title', 'Edit Absensi')
@section('page-title', 'Absensi')
@section('back-url', route('absensi.index'))

@section('content')
<div class="max-w-3xl mx-auto">
    <x-card title="Edit Absensi: {{ $absensi->nama_pekerja }}">

        {{-- Badge face recognition --}}
        @if($absensi->metode === 'face_recognition')
        <div class="mb-6 p-3 bg-purple-50 text-purple-800 rounded-lg font-body-sm text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">face</span>
            Data ini awalnya tercatat otomatis lewat Face Recognition. Anda tetap dapat mengoreksinya di sini.
        </div>
        @endif

        <form method="POST" action="{{ route('absensi.update', $absensi) }}"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            @method('PUT')

            {{-- Proyek --}}
            <x-form-group name="proyek_id" label="Proyek">
                <select name="proyek_id"
                        class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                        required>
                    @foreach($proyeks as $p)
                        <option value="{{ $p->id }}"
                                {{ $absensi->proyek_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </x-form-group>

            {{-- Nama Pekerja --}}
            <x-form-group name="nama_pekerja" label="Nama Pekerja">
                <input name="nama_pekerja"
                       value="{{ old('nama_pekerja', $absensi->nama_pekerja) }}"
                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                       required/>
            </x-form-group>

            {{-- Peran --}}
            <x-form-group name="peran" label="Peran">
                <input name="peran"
                       value="{{ old('peran', $absensi->peran) }}"
                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>

            {{-- Tanggal --}}
            <x-form-group name="tanggal" label="Tanggal">
                <input type="date" name="tanggal"
                       value="{{ \Carbon\Carbon::parse($absensi->tanggal)->toDateString() }}"
                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                       required/>
            </x-form-group>

            {{-- Status --}}
            <x-form-group name="status" label="Status">
                <select name="status" id="edit-status"
                        class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"
                        required
                        onchange="toggleEditFields(this.value)">
                    @foreach(['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpha'] as $val => $label)
                        <option value="{{ $val }}" {{ $absensi->status === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </x-form-group>

            {{-- Jam Masuk --}}
            <x-form-group name="jam_masuk" label="Jam Masuk">
                <input type="time" name="jam_masuk"
                       value="{{ old('jam_masuk', substr($absensi->jam_masuk ?? '', 0, 5)) }}"
                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>

            {{-- Jam Keluar --}}
            <x-form-group name="jam_keluar" label="Jam Keluar">
                <input type="time" name="jam_keluar"
                       value="{{ old('jam_keluar', substr($absensi->jam_keluar ?? '', 0, 5)) }}"
                       class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
            </x-form-group>

            {{-- Info & edit lembur --}}
            <div class="md:col-span-2 space-y-2">
                <p class="text-sm font-medium text-on-surface">Lembur Manual (menit)</p>
                <div class="flex items-center gap-3">
                    <input type="number" name="menit_lembur_override" min="0" max="720"
                           placeholder="Kosongkan = hitung otomatis dari jam"
                           value="{{ old('menit_lembur_override') }}"
                           class="w-56 px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                    <span class="text-xs text-on-surface-variant">
                        Menit. Kosongkan agar dihitung otomatis dari Jam Masuk & Keluar.
                    </span>
                </div>
                @if($absensi->menit_lembur > 0)
                <div class="flex items-center gap-2 p-3 bg-orange-50 border border-orange-200 rounded text-sm text-orange-800">
                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                    Lembur saat ini: <strong>{{ $absensi->lembur_label }}</strong>
                    (Rp {{ number_format($absensi->upah_lembur) }})
                </div>
                @endif
            </div>

            {{-- Keterangan --}}
            <div class="md:col-span-2">
                <x-form-group name="keterangan" label="Keterangan">
                    <input type="text" name="keterangan" maxlength="500"
                           value="{{ old('keterangan', $absensi->keterangan) }}"
                           placeholder="Alasan izin, sakit, catatan lainnya…"
                           class="w-full px-3 py-2 bg-surface-container-low border border-outline-variant rounded text-sm"/>
                </x-form-group>
            </div>

            {{-- ── Foto Snapshot ─────────────────────────────── --}}
            <div class="md:col-span-2 border border-outline-variant rounded p-4 space-y-3">
                <p class="font-label-caps text-label-caps text-on-surface-variant">FOTO SNAPSHOT</p>

                @if($absensi->foto_snapshot)
                <div class="flex items-start gap-4">
                    <img src="{{ asset('storage/' . $absensi->foto_snapshot) }}"
                         alt="Foto saat absensi"
                         class="w-24 h-24 object-cover rounded border border-outline-variant"
                         onerror="this.src=''; this.alt='Foto tidak tersedia'; this.classList.add('bg-surface-container-high')"/>
                    <div class="flex flex-col gap-2">
                        <p class="text-sm text-on-surface-variant">Foto bukti saat absensi wajah.</p>
                        <label class="inline-flex items-center gap-2 text-sm text-red-600 cursor-pointer">
                            <input type="checkbox" name="hapus_foto" value="1"
                                   class="rounded border-outline-variant"/>
                            Hapus foto ini
                        </label>
                    </div>
                </div>
                @else
                <p class="text-sm text-on-surface-variant">Belum ada foto snapshot untuk absensi ini.</p>
                @endif

                <div>
                    <label class="block text-sm font-medium mb-1">
                        {{ $absensi->foto_snapshot ? 'Ganti foto' : 'Unggah foto' }}
                        <span class="text-on-surface-variant font-normal">(opsional, maks 4 MB)</span>
                    </label>
                    <input type="file" name="foto_snapshot"
                           accept="image/*"
                           class="text-sm text-on-surface-variant
                                  file:mr-3 file:py-1.5 file:px-3
                                  file:border file:border-outline-variant file:rounded
                                  file:text-sm file:font-medium file:bg-surface-container-low
                                  hover:file:bg-surface-container-high file:cursor-pointer"/>
                </div>
            </div>

            {{-- ── Ringkasan Upah (read-only) ────────────────── --}}
            <div class="md:col-span-2 bg-surface-container-low rounded p-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">RINGKASAN UPAH</p>
                <div class="grid grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-on-surface-variant">Tarif Harian</p>
                        <p class="font-bold">Rp {{ number_format($absensi->tarif_harian) }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">Upah Lembur</p>
                        <p class="font-bold">Rp {{ number_format($absensi->upah_lembur) }}</p>
                    </div>
                    <div>
                        <p class="text-on-surface-variant">Total Upah Hari Ini</p>
                        <p class="font-bold text-primary">Rp {{ number_format($absensi->upah_hari_ini) }}</p>
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                <a href="{{ route('absensi.index') }}">
                    <x-button variant="secondary">Batal</x-button>
                </a>
                <x-button type="submit">Simpan Perubahan</x-button>
            </div>

        </form>
    </x-card>
</div>
@endsection

@push('scripts')
<script>
function toggleEditFields(val) {
    // Tidak ada toggle yang diperlukan di halaman edit,
    // semua field tetap ditampilkan agar admin bisa lengkapi data.
    // Fungsi ini tersedia jika nanti perlu extended.
}
</script>
@endpush
