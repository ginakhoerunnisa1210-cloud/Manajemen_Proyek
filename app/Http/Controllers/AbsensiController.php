<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\Pekerja;
use App\Models\Proyek;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AbsensiController extends Controller
{
    use ExcelKopSurat;

    // ── Scope proyek ids sesuai role ─────────────────────────────
    // Owner & PM → null (lihat semua). Admin → hanya proyek yang ditugaskan.
    // Kalau admin belum di-assign ke proyek mana pun, fallback ke semua proyek.
    private function scopedProyekIds(): ?array
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $ids = $user->proyekSebagaiAdmin()->pluck('proyeks.id')->toArray();
            return empty($ids) ? null : $ids;
        }

        // Owner & Project Manager melihat semua proyek
        return null;
    }

    // ── Index ─────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $this->authorize('access-absensi');

        $user     = auth()->user();
        $tanggal  = $request->tanggal ?? now()->toDateString();
        $proyekId = $request->proyek_id;

        // Scope proyek sesuai role
        $proyekIds = $this->scopedProyekIds();

        $absensis = Absensi::with(['proyek', 'pekerja'])
            ->whereDate('tanggal', $tanggal)
            ->when($proyekIds !== null, fn ($q) => $q->whereIn('proyek_id', $proyekIds))
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->orderBy('nama_pekerja')
            ->get();

        $hadirCount  = $absensis->where('status', 'hadir')->count();
        $sakitCount  = $absensis->where('status', 'sakit')->count();
        $izinCount   = $absensis->where('status', 'izin')->count();
        $alphaCount  = $absensis->where('status', 'alpha')->count();
        $totalPekerja = $absensis->count();
        $persenHadir = $totalPekerja ? round($hadirCount / $totalPekerja * 100) : 0;

        $pekerjas = Pekerja::with('proyek')
            ->whereNotNull('proyek_id')
            ->where('aktif', true)
            ->when($proyekIds !== null, fn ($q) => $q->whereIn('proyek_id', $proyekIds))
            ->orderBy('nama')
            ->get();

        $proyeks = $proyekIds !== null
            ? Proyek::whereIn('id', $proyekIds)->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();

        return view('absensi.index', compact(
            'absensis', 'hadirCount', 'sakitCount', 'izinCount', 'alphaCount',
            'persenHadir', 'pekerjas', 'tanggal', 'totalPekerja', 'proyeks', 'proyekId'
        ));
    }

    // ── Store (input manual) ──────────────────────────────────────
    public function store(Request $request)
    {
        $this->authorize('manage-absensi');

        $data = $request->validate([
            'pekerja_id'  => 'required|exists:pekerjas,id',
            'tanggal'     => 'required|date',
            'status'      => 'required|in:hadir,izin,sakit,alpha',
            'jam_masuk'   => 'nullable|date_format:H:i',
            'jam_keluar'  => 'nullable|date_format:H:i',
            'keterangan'  => 'nullable|string|max:500',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        $pekerja = Pekerja::with('proyek')->findOrFail($data['pekerja_id']);
        abort_unless($pekerja->proyek_id, 422, 'Pekerja belum terdaftar di proyek mana pun.');

        // Cek apakah sudah absen di tanggal yang sama
        $existing = Absensi::where('pekerja_id', $data['pekerja_id'])
            ->whereDate('tanggal', $data['tanggal'])
            ->first();

        if ($existing) {
            return back()
                ->withInput()
                ->with('error_absensi_dobel', $pekerja->nama . ' sudah tercatat absen pada tanggal tersebut (status: ' . $existing->status . ').');
        }

        $data['proyek_id']   = $pekerja->proyek_id;
        $data['nama_pekerja'] = $pekerja->nama;
        $data['peran']       = $pekerja->peran;
        $data['metode']      = 'manual';
        $data['tarif_harian'] = $pekerja->tarif_harian ?? 0;
        $data['tarif_lembur_per_jam'] = $this->hitungTarifLembur($pekerja->tarif_harian ?? 0);
        $data['menit_lembur'] = Absensi::hitungMenitLembur(
            $data['jam_masuk'] ?? null,
            $data['jam_keluar'] ?? null
        );

        Absensi::create($data);

        return back()->with('success', 'Absensi berhasil dicatat.');
    }

    // ── Checkout ─────────────────────────────────────────────────
    public function checkout(Absensi $absensi)
    {
        $this->authorize('manage-absensi');
        abort_unless(
            auth()->user()->proyekSebagaiAdmin()->whereKey($absensi->proyek_id)->exists(),
            403
        );

        if (! $absensi->jam_keluar) {
            $jamKeluar    = now()->format('H:i:s');
            $menitLembur  = Absensi::hitungMenitLembur($absensi->jam_masuk, $jamKeluar);
            $absensi->update([
                'jam_keluar'   => $jamKeluar,
                'menit_lembur' => $menitLembur,
            ]);
        }

        return back()->with('success', 'Jam pulang berhasil dicatat.');
    }

    // ── Scan page ─────────────────────────────────────────────────
    public function scanPage(Request $request)
    {
        $this->authorize('manage-absensi');
        $proyekIds = $this->scopedProyekIds();
        $proyeks = $proyekIds !== null
            ? Proyek::whereIn('id', $proyekIds)->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();
        return view('absensi.scan', compact('proyeks'));
    }

    // ── Known face descriptors (API) ──────────────────────────────
    public function knownDescriptors(Request $request)
    {
        $this->authorize('manage-absensi');

        $pekerjas = Pekerja::with('faceDescriptors')
            ->whereNotNull('proyek_id')
            ->where('aktif', true)
            ->where('wajah_terdaftar', true)
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->get();

        $data = $pekerjas->map(fn ($p) => [
            'id'          => $p->id,
            'nama'        => $p->nama,
            'peran'       => $p->peran,
            'proyek_id'   => $p->proyek_id,
            'descriptors' => $p->faceDescriptors->pluck('descriptor'),
        ])->filter(fn ($p) => collect($p['descriptors'])->isNotEmpty())->values();

        return response()->json($data);
    }

    // ── Catat dari wajah (API) — menerima foto snapshot base64 ───
    public function catatDariWajah(Request $request)
    {
        $this->authorize('manage-absensi');

        $data = $request->validate([
            'pekerja_id'    => 'required|exists:pekerjas,id',
            'foto_snapshot' => 'nullable|string',   // base64 data-URL dari canvas
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
        ]);

        $pekerja = Pekerja::with('proyek')->findOrFail($data['pekerja_id']);
        abort_unless($pekerja->proyek_id, 422);

        // Cegah absensi dobel
        $existing = Absensi::where('pekerja_id', $pekerja->id)
            ->whereDate('tanggal', now())
            ->first();

        if ($existing) {
            return response()->json([
                'success'          => false,
                'message'          => $pekerja->nama . ' sudah tercatat hadir hari ini.',
                'already_recorded' => true,
                'nama'             => $pekerja->nama,
            ]);
        }

        // Simpan foto snapshot jika dikirim
        $snapshotPath = null;
        if (! empty($data['foto_snapshot'])) {
            $snapshotPath = $this->simpanFotoSnapshot($data['foto_snapshot']);
        }

        $jamMasuk    = now()->format('H:i:s');
        $tarifHarian = $pekerja->tarif_harian ?? 0;

        $absensi = Absensi::create([
            'proyek_id'           => $pekerja->proyek_id,
            'pekerja_id'          => $pekerja->id,
            'nama_pekerja'        => $pekerja->nama,
            'peran'               => $pekerja->peran,
            'tanggal'             => now()->toDateString(),
            'status'              => 'hadir',
            'jam_masuk'           => $jamMasuk,
            'metode'              => 'face_recognition',
            'foto_snapshot'       => $snapshotPath,
            'tarif_harian'        => $tarifHarian,
            'tarif_lembur_per_jam' => $this->hitungTarifLembur($tarifHarian),
            'menit_lembur'        => 0,
            'latitude'            => $data['latitude'] ?? null,
            'longitude'           => $data['longitude'] ?? null,
        ]);

        return response()->json([
            'success'   => true,
            'message'   => 'Absensi wajah berhasil disimpan.',
            'nama'      => $pekerja->nama,
            'peran'     => $pekerja->peran,
            'proyek'    => $absensi->proyek->nama ?? '-',
            'jam_masuk' => $absensi->jam_masuk,
        ]);
    }

    // ── Edit ──────────────────────────────────────────────────────
    public function edit(Absensi $absensi)
    {
        $this->authorize('manage-absensi');
        abort_unless(
            auth()->user()->proyekSebagaiAdmin()->whereKey($absensi->proyek_id)->exists(),
            403
        );
        $proyeks = auth()->user()->proyekSebagaiAdmin()->get();
        return view('absensi.edit', compact('absensi', 'proyeks'));
    }

    // ── Update ────────────────────────────────────────────────────
    public function update(Request $request, Absensi $absensi)
    {
        $this->authorize('manage-absensi');
        abort_unless(
            auth()->user()->proyekSebagaiAdmin()->whereKey($absensi->proyek_id)->exists(),
            403
        );

        $data = $request->validate([
            'proyek_id'    => 'required|exists:proyeks,id',
            'nama_pekerja' => 'required|string',
            'peran'        => 'nullable|string',
            'tanggal'      => 'required|date',
            'status'       => 'required|in:hadir,izin,sakit,alpha',
            'jam_masuk'    => 'nullable|date_format:H:i',
            'jam_keluar'   => 'nullable|date_format:H:i',
            'menit_lembur_override' => 'nullable|integer|min:0',
            'keterangan'   => 'nullable|string|max:500',
            'hapus_foto'   => 'nullable|boolean',
        ]);

        abort_unless(
            auth()->user()->proyekSebagaiAdmin()->whereKey($data['proyek_id'])->exists(),
            403
        );
        if ($request->hasFile('foto_snapshot')) {
            $request->validate(['foto_snapshot' => 'image|max:4096']);
            if ($absensi->foto_snapshot) {
                \Storage::disk('public')->delete($absensi->foto_snapshot);
            }
            $data['foto_snapshot'] = $request->file('foto_snapshot')
                ->store('absensi-snapshot', 'public');
        } elseif (! empty($data['hapus_foto'])) {
            if ($absensi->foto_snapshot) {
                \Storage::disk('public')->delete($absensi->foto_snapshot);
            }
            $data['foto_snapshot'] = null;
        }

        // Hitung lembur: pakai override manual jika diisi, jika tidak hitung otomatis dari jam
        $overrideMenit = isset($data['menit_lembur_override']) && $data['menit_lembur_override'] !== ''
            ? (int) $data['menit_lembur_override']
            : null;

        if ($overrideMenit !== null) {
            $data['menit_lembur'] = $overrideMenit;
        } else {
            $data['menit_lembur'] = Absensi::hitungMenitLembur(
                $data['jam_masuk'] ?? null,
                $data['jam_keluar'] ?? null
            );
        }

        unset($data['hapus_foto'], $data['menit_lembur_override']);
        $absensi->update($data);

        return redirect()
            ->route('absensi.index', ['tanggal' => $data['tanggal']])
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    // ── Destroy ───────────────────────────────────────────────────
    public function destroy(Absensi $absensi)
    {
        $this->authorize('manage-absensi');
        abort_unless(
            auth()->user()->proyekSebagaiAdmin()->whereKey($absensi->proyek_id)->exists(),
            403
        );

        $tanggal = $absensi->tanggal->toDateString();

        if ($absensi->foto_snapshot) {
            \Storage::disk('public')->delete($absensi->foto_snapshot);
        }

        $absensi->delete();

        return redirect()
            ->route('absensi.index', ['tanggal' => $tanggal])
            ->with('success', 'Absensi berhasil dihapus.');
    }

    // ── Rekap per proyek ──────────────────────────────────────────
    public function rekap(Request $request)
    {
        $this->authorize('access-absensi');

        $bulan     = $request->bulan ?? now()->format('Y-m');
        $proyekId  = $request->proyek_id;
        $proyekIds = $this->scopedProyekIds();

        [$tahun, $bln] = explode('-', $bulan);

        $allRows = Absensi::with(['proyek', 'pekerja'])
            ->when($proyekIds !== null, fn ($q) => $q->whereIn('proyek_id', $proyekIds))
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->orderBy('tanggal')
            ->orderBy('nama_pekerja')
            ->get();

        // Rekap per pekerja (dengan detail harian)
        $rekapPekerja = $allRows
            ->groupBy('pekerja_id')
            ->map(function ($rows) {
                $first = $rows->first();
                $totalLembur = $rows->sum('menit_lembur');
                $jamLembur   = intdiv($totalLembur, 60);
                $menitLembur = $totalLembur % 60;
                return [
                    'pekerja_id'    => $first->pekerja_id,
                    'nama'          => $first->nama_pekerja,
                    'peran'         => $first->peran,
                    'proyek'        => $first->proyek->nama ?? '-',
                    'proyek_id'     => $first->proyek_id,
                    'hadir'         => $rows->where('status', 'hadir')->count(),
                    'sakit'         => $rows->where('status', 'sakit')->count(),
                    'izin'          => $rows->where('status', 'izin')->count(),
                    'alpha'         => $rows->where('status', 'alpha')->count(),
                    'total_lembur'  => $totalLembur,
                    'lembur_label'  => $jamLembur > 0
                                        ? $jamLembur . ' jam' . ($menitLembur > 0 ? ' ' . $menitLembur . ' mnt' : '')
                                        : ($menitLembur > 0 ? $menitLembur . ' mnt' : '-'),
                    'tarif_harian'  => $first->tarif_harian,
                    'upah_pokok'    => $rows->where('status', 'hadir')->count() * $first->tarif_harian,
                    'upah_lembur'   => $rows->sum('upah_lembur'),
                    'total_gaji'    => ($rows->where('status', 'hadir')->count() * $first->tarif_harian)
                                        + $rows->sum('upah_lembur'),
                    // Rincian harian untuk expand
                    'detail_harian' => $rows->sortBy('tanggal')->map(fn ($a) => [
                        'tanggal'    => $a->tanggal->translatedFormat('l, d M Y'),
                        'status'     => $a->status,
                        'jam_masuk'  => $a->jam_masuk,
                        'jam_keluar' => $a->jam_keluar,
                        'keterangan' => $a->keterangan,
                    ])->values(),
                ];
            })
            ->sortBy('nama')
            ->values();

        // Rekap per proyek (dengan daftar pekerja di dalamnya)
        $rekapProyek = $allRows
            ->groupBy('proyek_id')
            ->map(function ($rows) use ($rekapPekerja) {
                $proyekNama  = $rows->first()->proyek->nama ?? '-';
                $thisProyekId = $rows->first()->proyek_id;
                $uniqueWorkers = $rows->groupBy('pekerja_id')->count();

                // Ambil rekap pekerja yang termasuk proyek ini
                $pekerjaProyek = $rekapPekerja->filter(fn ($r) => $r['proyek_id'] == $thisProyekId)->values();

                return [
                    'proyek_id'      => $thisProyekId,
                    'proyek'         => $proyekNama,
                    'jumlah_pekerja' => $uniqueWorkers,
                    'hadir'          => $rows->where('status', 'hadir')->count(),
                    'sakit'          => $rows->where('status', 'sakit')->count(),
                    'izin'           => $rows->where('status', 'izin')->count(),
                    'alpha'          => $rows->where('status', 'alpha')->count(),
                    'total_gaji'     => $rows->sum(fn ($a) => $a->upah_hari_ini),
                    'pekerja'        => $pekerjaProyek,
                ];
            })
            ->values();

        $proyeks = $proyekIds !== null
            ? Proyek::whereIn('id', $proyekIds)->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();

        return view('absensi.rekap', compact(
            'rekapPekerja', 'rekapProyek', 'bulan', 'proyekId', 'proyeks'
        ));
    }

    // ── Export Excel ──────────────────────────────────────────────
    public function export(Request $request)
    {
        $this->authorize('access-absensi');

        $bulan    = $request->bulan ?? now()->format('Y-m');
        $proyekId = $request->proyek_id;
        $proyekIds = $this->scopedProyekIds();

        [$tahun, $bln] = explode('-', $bulan);

        $absensis = Absensi::with('proyek')
            ->when($proyekIds !== null, fn ($q) => $q->whereIn('proyek_id', $proyekIds))
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->orderBy('tanggal')
            ->orderBy('nama_pekerja')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Absensi');

        // Kop surat
        $partner = $proyekId ? \App\Models\Proyek::find($proyekId)?->perusahaan : null;
        $row = $this->tulisKopSurat($sheet, 'M', $partner);

        // Judul
        $sheet->mergeCells("A{$row}:M{$row}");
        $sheet->setCellValue("A{$row}", 'REKAP ABSENSI PEKERJA');
        $sheet->getStyle("A{$row}")->applyFromArray(['font' => ['bold' => true, 'size' => 13], 'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]]);
        $row++;
        $sheet->mergeCells("A{$row}:M{$row}");
        $sheet->setCellValue("A{$row}", \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y'));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row += 2;

        // Header
        $headers = [
            'A' => 'Tanggal', 'B' => 'Nama Pekerja', 'C' => 'Peran', 'D' => 'Proyek',
            'E' => 'Status', 'F' => 'Jam Masuk', 'G' => 'Jam Keluar', 'H' => 'Lembur',
            'I' => 'Keterangan', 'J' => 'Metode', 'K' => 'Tarif Harian', 'L' => 'Upah Lembur', 'M' => 'Total Upah',
        ];

        foreach ($headers as $col => $label) {
            $sheet->setCellValue("{$col}{$row}", $label);
            $sheet->getStyle("{$col}{$row}")->getFont()->setBold(true);
            $sheet->getStyle("{$col}{$row}")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF1E293B');
            $sheet->getStyle("{$col}{$row}")->getFont()->getColor()->setARGB('FFFFFFFF');
        }
        $row++;

        // Data
        foreach ($absensis as $a) {
            $sheet->setCellValue("A{$row}", $a->tanggal->toDateString());
            $sheet->setCellValue("B{$row}", $a->nama_pekerja);
            $sheet->setCellValue("C{$row}", $a->peran ?? '-');
            $sheet->setCellValue("D{$row}", $a->proyek->nama ?? '-');
            $sheet->setCellValue("E{$row}", strtoupper($a->status));
            $sheet->setCellValue("F{$row}", $a->jam_masuk ?? '-');
            $sheet->setCellValue("G{$row}", $a->jam_keluar ?? '-');
            $sheet->setCellValue("H{$row}", $a->lembur_label);
            $sheet->setCellValue("I{$row}", $a->keterangan ?? '');
            $sheet->setCellValue("J{$row}", $a->metode === 'face_recognition' ? 'Wajah' : 'Manual');
            $sheet->setCellValue("K{$row}", $a->tarif_harian);
            $sheet->setCellValue("L{$row}", $a->upah_lembur);
            $sheet->setCellValue("M{$row}", $a->upah_hari_ini);

            // Warna baris berdasar status
            $bgColor = match ($a->status) {
                'hadir' => 'FFF0FDF4',
                'sakit' => 'FFFEFCE8',
                'izin'  => 'FFEFF6FF',
                'alpha' => 'FFFFF1F2',
                default => 'FFFFFFFF',
            };
            $sheet->getStyle("A{$row}:M{$row}")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB($bgColor);
            $row++;
        }

        // Auto-size
        foreach (array_keys($headers) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'absensi-' . $bulan . '.xlsx';
        $writer   = new XlsxWriter($spreadsheet);

        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }

    // ── Helpers private ───────────────────────────────────────────

    // ── Export PDF ────────────────────────────────────────────────
    public function exportPdf(Request $request)    {
        $this->authorize('access-absensi');

        $bulan     = $request->bulan ?? now()->format('Y-m');
        $proyekId  = $request->proyek_id;
        $proyekIds = $this->scopedProyekIds();

        [$tahun, $bln] = explode('-', $bulan);

        $absensis = Absensi::with('proyek')
            ->when($proyekIds !== null, fn ($q) => $q->whereIn('proyek_id', $proyekIds))
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->orderBy('tanggal')
            ->orderBy('nama_pekerja')
            ->get();

        $partner = $proyekId ? \App\Models\Proyek::find($proyekId)?->perusahaan : null;

        return Pdf::loadView('absensi.pdf', compact('absensis', 'bulan', 'partner'))
            ->setPaper('a4', 'landscape')
            ->download('absensi-' . $bulan . '.pdf');
    }

    // ── Slip Gaji: Halaman Preview/Edit ──────────────────────────
    public function slipGajiPreview(Request $request, Pekerja $pekerja)
    {
        $this->authorize('access-absensi');

        $bulan = $request->bulan ?? now()->format('Y-m');
        [$tahun, $bln] = explode('-', $bulan);

        $pekerja->load('proyek.perusahaan');

        $absensis = Absensi::where('pekerja_id', $pekerja->id)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->orderBy('tanggal')
            ->get();

        $totalHadir   = $absensis->where('status', 'hadir')->count();
        $totalSakit   = $absensis->where('status', 'sakit')->count();
        $totalIzin    = $absensis->where('status', 'izin')->count();
        $totalAlpha   = $absensis->where('status', 'alpha')->count();
        $totalMenitLembur = $absensis->sum('menit_lembur');
        $jamLembur    = intdiv($totalMenitLembur, 60);
        $menitLembur  = $totalMenitLembur % 60;
        $upahPokok    = $totalHadir * ($pekerja->tarif_harian ?? 0);
        $upahLembur   = $absensis->sum('upah_lembur');
        $totalPenghasilan = $upahPokok + $upahLembur;

        $perusahaan = $pekerja->proyek?->perusahaan
            ?? \App\Models\Perusahaan::where('jenis', 'perusahaan')->first();

        return view('absensi.slip-gaji-preview', compact(
            'pekerja', 'absensis', 'bulan', 'perusahaan',
            'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpha',
            'jamLembur', 'menitLembur', 'totalMenitLembur',
            'upahPokok', 'upahLembur', 'totalPenghasilan'
        ));
    }

    // ── Slip Gaji: Generate PDF ───────────────────────────────────
    public function slipGajiCetak(Request $request, Pekerja $pekerja)
    {
        $this->authorize('access-absensi');

        $bulan = $request->bulan ?? now()->format('Y-m');
        [$tahun, $bln] = explode('-', $bulan);

        $pekerja->load('proyek.perusahaan');

        $absensis = Absensi::where('pekerja_id', $pekerja->id)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bln)
            ->orderBy('tanggal')
            ->get();

        $totalHadir   = $absensis->where('status', 'hadir')->count();
        $totalSakit   = $absensis->where('status', 'sakit')->count();
        $totalIzin    = $absensis->where('status', 'izin')->count();
        $totalAlpha   = $absensis->where('status', 'alpha')->count();
        $totalMenitLembur = $absensis->sum('menit_lembur');
        $jamLembur    = intdiv($totalMenitLembur, 60);
        $menitLembur  = $totalMenitLembur % 60;
        $upahPokok    = $totalHadir * ($pekerja->tarif_harian ?? 0);
        $upahLembur   = $absensis->sum('upah_lembur');
        $totalPenghasilan = $upahPokok + $upahLembur;

        // Data yang bisa diedit dari form preview
        $namaKaryawan  = $request->nama_karyawan  ?? $pekerja->nama;
        $jabatan       = $request->jabatan        ?? $pekerja->peran ?? '-';
        $proyekNama    = $request->proyek_nama    ?? ($pekerja->proyek?->nama ?? '-');
        $catatan       = $request->catatan        ?? '';

        // Potongan dari form (array nama + jumlah)
        $potonganNama   = $request->potongan_nama   ?? [];
        $potonganJumlah = $request->potongan_jumlah ?? [];
        $potongan = collect($potonganNama)->map(function ($nama, $i) use ($potonganJumlah) {
            $jumlah = (int) str_replace(['.', ','], '', $potonganJumlah[$i] ?? 0);
            return ['nama' => $nama, 'jumlah' => $jumlah];
        })->filter(fn ($p) => $p['nama'] !== '' && $p['jumlah'] > 0)->values();

        $totalPotongan = $potongan->sum('jumlah');
        $totalGajiBersih = $totalPenghasilan - $totalPotongan;

        $perusahaan = $pekerja->proyek?->perusahaan
            ?? \App\Models\Perusahaan::where('jenis', 'perusahaan')->first();

        $filename = 'slip-gaji-' . Str::slug($namaKaryawan) . '-' . $bulan . '.pdf';

        return Pdf::loadView('absensi.slip-gaji', compact(
            'pekerja', 'absensis', 'bulan', 'perusahaan',
            'namaKaryawan', 'jabatan', 'proyekNama', 'catatan',
            'totalHadir', 'totalSakit', 'totalIzin', 'totalAlpha',
            'jamLembur', 'menitLembur', 'totalMenitLembur',
            'upahPokok', 'upahLembur', 'totalPenghasilan',
            'potongan', 'totalPotongan', 'totalGajiBersih'
        ))
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    /** Tarif lembur = 1.5× tarif_harian ÷ 8 jam */
    private function hitungTarifLembur(int $tarifHarian): int
    {
        if ($tarifHarian <= 0) return 0;
        return (int) round($tarifHarian * 1.5 / 8);
    }

    /** Simpan foto snapshot base64 ke storage/absensi-snapshot via Storage disk */
    private function simpanFotoSnapshot(string $base64): ?string
    {
        if (! str_contains($base64, ',')) return null;

        [, $data] = explode(',', $base64, 2);
        $decoded  = base64_decode($data);
        if (! $decoded) return null;

        $filename = 'absensi-snapshot/snap_' . uniqid('', true) . '.jpg';
        \Storage::disk('public')->put($filename, $decoded);
        return $filename;
    }
}
