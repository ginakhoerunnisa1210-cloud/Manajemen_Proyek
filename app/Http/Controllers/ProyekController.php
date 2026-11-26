<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Proyek;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $proyeks = Proyek::with('projectManager')
            ->when(auth()->user()->isAdmin(), fn ($q) => $q->whereIn('proyeks.id', auth()->user()->proyekSebagaiAdmin()->pluck('proyeks.id')))
            ->when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);

        return view('proyek.index', compact('proyeks'));
    }

    public function create()
    {
        $this->authorize('manage-proyek');
        $managers = User::where('role', 'project_manager')->get();
        $admins = User::where('role', 'admin')->orderBy('name')->get();
        $perusahaans = Perusahaan::orderBy('nama')->get();
        return view('proyek.create', compact('managers', 'admins', 'perusahaans'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-proyek');
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'lokasi' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'nilai_kontrak' => ['nullable', 'numeric'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'project_manager_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'project_manager')),
            ],
            'admin_ids' => ['nullable', 'array'],
            'admin_ids.*' => ['exists:users,id'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        // 'klien' (teks bebas) diisi otomatis dari nama perusahaan terpilih supaya
        // tampilan lama yang masih memakai $proyek->klien tetap tampil benar,
        // tanpa perlu mengetik ulang nama perusahaan sebagai teks bebas (Tahap 11).
        if (!empty($data['perusahaan_id'])) {
            $data['klien'] = Perusahaan::find($data['perusahaan_id'])->nama;
        }

        $data['kode_proyek'] = $this->generateProjectCode($data['nama']);

        $adminIds = $data['admin_ids'] ?? [];
        unset($data['admin_ids']);

        // Jika PM tidak memilih admin sama sekali, otomatis tautkan SEMUA admin
        // supaya data proyek (keuangan, dokumentasi, absensi, pekerja) langsung
        // terlihat oleh admin tanpa perlu assignment manual (default-on).
        if (empty($adminIds)) {
            $adminIds = User::where('role', 'admin')->pluck('id')->toArray();
        }

        $proyek = Proyek::create($data);
        $proyek->admins()->sync($adminIds);

        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil ditambahkan.');
    }

    private function generateProjectCode(string $name): string
    {
        $prefix = Str::upper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3)) ?: 'PRJ';
        $prefix = str_pad($prefix, 3, 'X');
        $code = $prefix . '-' . now()->format('ymd');
        $suffix = 1;

        while (Proyek::where('kode_proyek', $code)->exists()) {
            $code = $prefix . '-' . now()->format('ymd') . '-' . $suffix++;
        }

        return $code;
    }

    public function show(Proyek $proyek)
    {
        if (auth()->user()->isAdmin()) abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($proyek->id)->exists(), 403);
        $proyek->load(['rabItems', 'progressUpdates', 'keuanganTransaksis', 'dokumentasis', 'laporanHarians' => fn ($q) => $q->latest()->take(5)]);
        $realisasiProyek = $proyek->progressUpdates->last()?->realisasi_percent ?? $proyek->progress_percent;
        $totalRab = $proyek->totalRab();
        $totalRealisasi = $proyek->keuanganTransaksis()->where('jenis', 'pengeluaran')->sum('jumlah');

        return view('proyek.show', compact('proyek', 'realisasiProyek', 'totalRab', 'totalRealisasi'));
    }

    public function dashboardProyek(Proyek $proyek)
    {
        if (auth()->user()->isAdmin()) abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($proyek->id)->exists(), 403);
        $proyek->load(['progressUpdates', 'laporanHarians' => fn ($q) => $q->latest()->take(5), 'absensis' => fn ($q) => $q->whereDate('tanggal', now())]);
        $realisasiProyek = $proyek->progressUpdates->last()?->realisasi_percent ?? $proyek->progress_percent;
        $totalRab = $proyek->totalRab();
        $totalRealisasi = $proyek->keuanganTransaksis()->where('jenis', 'pengeluaran')->sum('jumlah');
        $sisaBudget = max(0, $totalRab - $totalRealisasi);
        $persenTerpakai = $totalRab > 0 ? round(($totalRealisasi / $totalRab) * 100, 1) : 0;
        $pekerjaHadir = $proyek->absensis->where('status', 'hadir')->count();
        $totalPekerja = $proyek->absensis->count();
        $barangRendah = \App\Models\Barang::whereColumn('stok', '<=', 'stok_minimum')->take(3)->get();

        return view('proyek.dashboard', compact(
            'proyek', 'realisasiProyek', 'totalRab', 'totalRealisasi', 'sisaBudget', 'persenTerpakai', 'pekerjaHadir', 'totalPekerja', 'barangRendah'
        ));
    }

    public function edit(Proyek $proyek)
    {
        $this->authorize('manage-proyek');
        $managers = User::where('role', 'project_manager')->get();
        $admins = User::where('role', 'admin')->orderBy('name')->get();
        $perusahaans = Perusahaan::orderBy('nama')->get();
        $proyek->load('admins');
        return view('proyek.edit', compact('proyek', 'managers', 'admins', 'perusahaans'));
    }

    public function update(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-proyek');
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'lokasi' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'nilai_kontrak' => ['nullable', 'numeric'],
            'status' => ['required', 'in:perencanaan,berjalan,selesai,ditangguhkan,terlambat'],
            'progress_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'project_manager_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'project_manager')),
            ],
            'admin_ids' => ['nullable', 'array'],
            'admin_ids.*' => ['exists:users,id'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if (!empty($data['perusahaan_id'])) {
            $data['klien'] = Perusahaan::find($data['perusahaan_id'])->nama;
        }

        $adminIds = $data['admin_ids'] ?? [];
        unset($data['admin_ids']);

        // Jika PM tidak memilih admin sama sekali, otomatis tautkan SEMUA admin
        // supaya data proyek tetap terlihat oleh admin setelah edit.
        if (empty($adminIds)) {
            $adminIds = User::where('role', 'admin')->pluck('id')->toArray();
        }

        $proyek->update($data);
        $proyek->admins()->sync($adminIds);

        return redirect()->route('proyek.show', $proyek)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek)
    {
        $this->authorize('manage-proyek');
        $proyek->delete();
        return redirect()->route('proyek.index')->with('success', 'Proyek berhasil dihapus.');
    }
}
