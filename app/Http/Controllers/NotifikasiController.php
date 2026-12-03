<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\BarangMutasi;
use App\Models\KeuanganTransaksi;
use App\Models\LaporanHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NotifikasiController extends Controller
{
    /**
     * Ambil 15 aktivitas terbaru dari berbagai modul sebagai notifikasi.
     * Tidak memerlukan tabel notifikasi khusus — data diambil dari tabel yang sudah ada.
     */
    public function index(Request $request)
    {
        // Hanya balas JSON (dipanggil via fetch dari topbar)
        if (! $request->ajax() && ! $request->wantsJson()) {
            abort(404);
        }

        $user = auth()->user();
        $items = collect();

        // ── Laporan Harian terbaru ──────────────────────────────
        try {
            $laporans = LaporanHarian::with('proyek')
                ->latest()
                ->take(5)
                ->get();

            foreach ($laporans as $l) {
                $items->push([
                    'id'         => 'laporan-' . $l->id,
                    'jenis'      => 'laporan',
                    'icon'       => 'description',
                    'judul'      => 'Laporan Harian: ' . ($l->proyek->nama ?? '-'),
                    'pesan'      => $l->progress_hari_ini
                                    ? \Illuminate\Support\Str::limit($l->progress_hari_ini, 60)
                                    : 'Laporan diunggah',
                    'url'        => route('laporan.show', $l->id),
                    'created_at' => $l->created_at,
                    'dibaca_at'  => $this->sudahDibaca('laporan-' . $l->id),
                ]);
            }
        } catch (\Exception $e) {}

        // ── Transaksi Keuangan terbaru ──────────────────────────
        try {
            $transaksis = KeuanganTransaksi::latest()->take(5)->get();

            foreach ($transaksis as $t) {
                $items->push([
                    'id'         => 'keuangan-' . $t->id,
                    'jenis'      => 'keuangan',
                    'icon'       => $t->jenis === 'pemasukan' ? 'trending_up' : 'trending_down',
                    'judul'      => ucfirst($t->jenis) . ': Rp ' . number_format($t->nominal, 0, ',', '.'),
                    'pesan'      => $t->deskripsi
                                    ? \Illuminate\Support\Str::limit($t->deskripsi, 60)
                                    : 'Transaksi ' . $t->jenis,
                    'url'        => route('keuangan.show', $t->id),
                    'created_at' => $t->created_at,
                    'dibaca_at'  => $this->sudahDibaca('keuangan-' . $t->id),
                ]);
            }
        } catch (\Exception $e) {}

        // ── Barang Masuk / Keluar terbaru ───────────────────────
        try {
            $mutasis = BarangMutasi::with('barang')
                ->latest()
                ->take(5)
                ->get();

            foreach ($mutasis as $m) {
                $items->push([
                    'id'         => 'barang-' . $m->id,
                    'jenis'      => 'barang',
                    'icon'       => $m->jenis === 'masuk' ? 'download' : 'upload',
                    'judul'      => 'Barang ' . ucfirst($m->jenis) . ': ' . ($m->barang->nama ?? '-'),
                    'pesan'      => $m->jumlah . ' ' . ($m->barang->satuan ?? '') . ($m->keterangan ? ' — ' . $m->keterangan : ''),
                    'url'        => route('barang.index'),
                    'created_at' => $m->created_at,
                    'dibaca_at'  => $this->sudahDibaca('barang-' . $m->id),
                ]);
            }
        } catch (\Exception $e) {}

        // ── Absensi terbaru ─────────────────────────────────────
        try {
            $absensis = Absensi::where('status', '!=', 'hadir')
                ->latest()
                ->take(3)
                ->get();

            foreach ($absensis as $a) {
                $items->push([
                    'id'         => 'absensi-' . $a->id,
                    'jenis'      => 'absensi',
                    'icon'       => 'face',
                    'judul'      => 'Absensi ' . ucfirst($a->status) . ': ' . $a->nama_pekerja,
                    'pesan'      => $a->keterangan ? \Illuminate\Support\Str::limit($a->keterangan, 60) : 'Status: ' . $a->status,
                    'url'        => route('absensi.index'),
                    'created_at' => $a->created_at,
                    'dibaca_at'  => $this->sudahDibaca('absensi-' . $a->id),
                ]);
            }
        } catch (\Exception $e) {}

        // Urutkan terbaru dulu, ambil 15
        $sorted = $items->sortByDesc('created_at')->take(15)->values();

        // Hitung unread
        $unread = $sorted->filter(fn ($n) => $n['dibaca_at'] === null)->count();

        return response()->json([
            'items'  => $sorted,
            'unread' => $unread,
        ]);
    }

    /**
     * Tandai satu notifikasi sebagai sudah dibaca (simpan di session).
     */
    public function baca(Request $request, string $id)
    {
        if (! $request->ajax() && ! $request->wantsJson()) {
            abort(404);
        }

        $key = 'notif_read_' . auth()->id();
        $read = session($key, []);
        $read[$id] = now()->toIso8601String();
        session([$key => $read]);

        return response()->json(['ok' => true]);
    }

    /**
     * Tandai semua notifikasi sebagai dibaca.
     */
    public function bacaSemua(Request $request)
    {
        if (! $request->ajax() && ! $request->wantsJson()) {
            abort(404);
        }

        // Simpan timestamp "baca semua" di session — notif sebelum waktu ini dianggap dibaca
        session(['notif_read_all_' . auth()->id() => now()->toIso8601String()]);

        return response()->json(['ok' => true]);
    }

    /**
     * Cek apakah notifikasi dengan id tertentu sudah dibaca.
     */
    private function sudahDibaca(string $id): ?string
    {
        $key    = 'notif_read_' . auth()->id();
        $keyAll = 'notif_read_all_' . auth()->id();

        $readAll = session($keyAll);
        if ($readAll) {
            return $readAll; // semua dianggap dibaca
        }

        $read = session($key, []);
        return $read[$id] ?? null;
    }
}
