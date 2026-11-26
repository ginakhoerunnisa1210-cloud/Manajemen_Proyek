<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Models\KeuanganTransaksi;
use App\Models\LaporanHarian;
use App\Models\BarangMutasi;
use App\Models\Barang;

class DashboardController extends Controller
{
    public function index()
    {
        $isAdmin = auth()->user()->isAdmin();
        $projectIds = $isAdmin ? auth()->user()->proyekSebagaiAdmin()->pluck('proyeks.id') : null;
        $proyekQuery = Proyek::query()->when($isAdmin, fn ($q) => $q->whereIn('id', $projectIds));

        $totalProyek = (clone $proyekQuery)->count();
        $proyekAktif = (clone $proyekQuery)->where('status', 'berjalan')->count();
        $nilaiKontrak = (clone $proyekQuery)->sum('nilai_kontrak');
        $proyekDashboard = (clone $proyekQuery)->with('progressUpdates')->latest()->take(8)->get();
        $pengeluaranBulanIni = KeuanganTransaksi::where('jenis', 'pengeluaran')
            ->when($isAdmin, fn ($q) => $q->where(function ($query) use ($projectIds) {
                $query->whereNull('proyek_id')->orWhereIn('proyek_id', $projectIds);
            }))
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('jumlah');

        $monthlyPengeluaran = array_fill(1, 12, 0);
        $monthlyRows = KeuanganTransaksi::where('jenis', 'pengeluaran')
            ->when($isAdmin, fn ($q) => $q->where(function ($query) use ($projectIds) {
                $query->whereNull('proyek_id')->orWhereIn('proyek_id', $projectIds);
            }))
            ->whereYear('tanggal', now()->year)
            ->get(['tanggal', 'jumlah']);
        foreach ($monthlyRows as $row) {
            $monthlyPengeluaran[$row->tanggal->month] += (float) $row->jumlah;
        }

        $aktivitasTerakhir = collect()
            ->concat(LaporanHarian::with('proyek')
                ->when($isAdmin, fn ($q) => $q->whereIn('proyek_id', $projectIds))
                ->latest()->take(5)->get()
                ->map(fn ($l) => [
                    'judul' => 'Laporan Harian - ' . ($l->proyek->nama ?? '-'),
                    'waktu' => $l->created_at,
                    'icon'  => 'description',
                    'jenis' => 'laporan',
                ]))
            ->concat(BarangMutasi::with('barang')
                ->when($isAdmin, fn ($q) => $q->where(function ($query) use ($projectIds) {
                    $query->whereNull('proyek_id')->orWhereIn('proyek_id', $projectIds);
                }))
                ->latest()->take(5)->get()
                ->map(fn ($m) => [
                    'judul' => ($m->jenis === 'masuk' ? '📦 Barang Masuk' : '📤 Barang Keluar') . ': ' . ($m->barang->nama ?? '-') . ' (' . number_format($m->jumlah, 0, ',', '.') . ' ' . ($m->barang->satuan ?? '') . ')',
                    'waktu' => $m->created_at,
                    'icon'  => $m->jenis === 'masuk' ? 'add_box' : 'outbox',
                    'jenis' => $m->jenis,
                ]))
            ->sortByDesc('waktu')
            ->take(6);

        $barangRendah = Barang::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalProyek', 'proyekAktif', 'nilaiKontrak', 'pengeluaranBulanIni',
            'monthlyPengeluaran', 'proyekDashboard', 'barangRendah', 'aktivitasTerakhir'
        ));
    }
}
