<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\Proyek;
use App\Models\RabBobotMingguan;
use App\Models\RabItem;
use App\Models\RabMingguProyek;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RabBobotController extends Controller
{
    use ExcelKopSurat;
    // ──────────────────────────────────────────────────────────────────
    //  SHOW — Kurva-S
    // ──────────────────────────────────────────────────────────────────
    public function show(Proyek $proyek)
    {
        $items    = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();
        $totalRab = (float) $items->sum('jumlah');

        // Hitung bobot % masing-masing item
        $items = $items->map(function ($item) use ($totalRab) {
            $item->bobot_persen = $totalRab > 0
                ? round((float) $item->jumlah / $totalRab * 100, 4)
                : 0;
            return $item;
        });

        // Semua minggu yang sudah didefinisikan untuk proyek ini
        $minggus = $proyek->rabMingguProyek()->orderBy('minggu_ke')->get();
        $totalMinggu = $minggus->count();

        // Semua data bobot: [rab_item_id][minggu_ke] = {rencana, realisasi}
        $allBobot = $proyek->rabBobotMingguan()->get();
        $bobotMap = [];
        foreach ($allBobot as $b) {
            $bobotMap[$b->rab_item_id][$b->minggu_ke] = [
                'rencana'   => (float) $b->rencana,
                'realisasi' => (float) $b->realisasi,
            ];
        }

        // Hitung total rencana/realisasi per minggu (untuk baris footer + grafik)
        $perMinggu = [];
        foreach ($minggus as $m) {
            $mk = $m->minggu_ke;
            $rencana   = 0;
            $realisasi = 0;
            foreach ($items as $item) {
                $rencana   += $bobotMap[$item->id][$mk]['rencana']   ?? 0;
                $realisasi += $bobotMap[$item->id][$mk]['realisasi'] ?? 0;
            }
            $perMinggu[$mk] = [
                'rencana'   => round($rencana, 2),
                'realisasi' => round($realisasi, 2),
                'is_libur'  => $m->is_libur,
                'label'     => $m->label ?: "M{$mk}",
                'tanggal'   => $m->tanggal_mulai,
            ];
        }

        // Kumulatif rencana & realisasi
        $kumulatifRencana   = [];
        $kumulatifRealisasi = [];
        $cumR = 0;
        $cumA = 0;
        foreach ($minggus as $m) {
            $mk   = $m->minggu_ke;
            $cumR += $perMinggu[$mk]['rencana'];
            $cumA += $perMinggu[$mk]['realisasi'];
            $kumulatifRencana[$mk]   = round($cumR, 2);
            $kumulatifRealisasi[$mk] = round($cumA, 2);
        }

        // Deviasi = Realisasi Kumulatif - Rencana Kumulatif
        $deviasi = [];
        foreach ($minggus as $m) {
            $mk = $m->minggu_ke;
            // Hanya tampil deviasi jika realisasi sudah ada (ada input realisasi minggu ini atau sebelumnya)
            $adaRealisasi = collect($bobotMap)->contains(fn($mk_data) => isset($mk_data[$mk]));
            $deviasi[$mk] = isset($kumulatifRealisasi[$mk])
                ? round($kumulatifRealisasi[$mk] - $kumulatifRencana[$mk], 2)
                : null;
        }

        return view('rab.bobot', compact(
            'proyek', 'items', 'totalRab', 'minggus', 'totalMinggu',
            'bobotMap', 'perMinggu', 'kumulatifRencana', 'kumulatifRealisasi', 'deviasi'
        ));
    }

    // ──────────────────────────────────────────────────────────────────
    //  SETUP MINGGU — definisikan berapa minggu proyek ini
    // ──────────────────────────────────────────────────────────────────
    public function setupMinggu(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-rab');

        $data = $request->validate([
            'minggu_ke'      => ['required', 'array'],
            'minggu_ke.*'    => ['integer', 'min:1'],
            'tanggal_mulai'  => ['required', 'array'],
            'tanggal_mulai.*'=> ['date'],
            'label'          => ['nullable', 'array'],
            'label.*'        => ['nullable', 'string', 'max:10'],
            'is_libur'       => ['nullable', 'array'],
        ]);

        foreach ($data['minggu_ke'] as $i => $mk) {
            RabMingguProyek::updateOrCreate(
                ['proyek_id' => $proyek->id, 'minggu_ke' => $mk],
                [
                    'tanggal_mulai' => $data['tanggal_mulai'][$i],
                    'label'         => $data['label'][$i] ?? "M{$mk}",
                    'is_libur'      => isset($data['is_libur'][$i]),
                ]
            );
        }

        return back()->with('success', 'Setup minggu berhasil disimpan.');
    }

    // ──────────────────────────────────────────────────────────────────
    //  STORE — simpan rencana & realisasi per item per minggu
    // ──────────────────────────────────────────────────────────────────
    public function store(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-rab');

        $request->validate([
            'minggu_ke'   => ['required', 'integer', 'min:1'],
            'tipe'        => ['required', 'in:rencana,realisasi'],
            'bobot'       => ['required', 'array'],
            'bobot.*'     => ['numeric', 'min:0', 'max:100'],
        ]);

        $mingguKe = (int) $request->minggu_ke;
        $tipe     = $request->tipe; // 'rencana' atau 'realisasi'
        $totalRab = (float) $proyek->rabItems()->sum('jumlah');

        // Pastikan minggu ini sudah ada di rab_minggu_proyek
        $minggu = RabMingguProyek::where('proyek_id', $proyek->id)
                                 ->where('minggu_ke', $mingguKe)
                                 ->first();
        if (! $minggu) {
            return back()->with('error', "Minggu ke-{$mingguKe} belum di-setup. Tambahkan minggu terlebih dahulu.");
        }

        foreach ($request->bobot as $rabItemId => $persen) {
            $item = RabItem::where('id', $rabItemId)->where('proyek_id', $proyek->id)->first();
            if (! $item) continue;

            $bobot_pekerjaan = $totalRab > 0
                ? round((float) $item->jumlah / $totalRab * 100, 4)
                : 0;

            $existing = RabBobotMingguan::firstOrNew([
                'rab_item_id' => $rabItemId,
                'proyek_id'   => $proyek->id,
                'minggu_ke'   => $mingguKe,
            ]);

            $existing->tanggal_minggu  = $minggu->tanggal_mulai;
            $existing->bobot_pekerjaan = $bobot_pekerjaan;
            $existing->{$tipe}         = (float) $persen;
            $existing->save();
        }

        return back()->with('success', ucfirst($tipe) . " minggu ke-{$mingguKe} berhasil disimpan.");
    }

    // ──────────────────────────────────────────────────────────────────
    //  PDF — Kurva-S
    // ──────────────────────────────────────────────────────────────────
    public function pdf(Proyek $proyek)
    {
        $items    = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();
        $totalRab = (float) $items->sum('jumlah');
        $items    = $items->map(fn ($i) => tap($i, fn ($x) => $x->bobot_persen = $totalRab > 0 ? round((float) $x->jumlah / $totalRab * 100, 4) : 0));
        $minggus  = $proyek->rabMingguProyek()->orderBy('minggu_ke')->get();

        $allBobot = $proyek->rabBobotMingguan()->get();
        $bobotMap = [];
        foreach ($allBobot as $b) {
            $bobotMap[$b->rab_item_id][$b->minggu_ke] = ['rencana' => (float) $b->rencana, 'realisasi' => (float) $b->realisasi];
        }

        $perMinggu          = [];
        $kumulatifRencana   = [];
        $kumulatifRealisasi = [];
        $deviasi            = [];
        $cumR = $cumA = 0;
        foreach ($minggus as $m) {
            $mk = $m->minggu_ke;
            $r  = collect($items)->sum(fn ($i) => $bobotMap[$i->id][$mk]['rencana']   ?? 0);
            $a  = collect($items)->sum(fn ($i) => $bobotMap[$i->id][$mk]['realisasi'] ?? 0);
            $cumR += $r; $cumA += $a;
            $perMinggu[$mk]          = ['rencana' => round($r, 2), 'realisasi' => round($a, 2), 'is_libur' => $m->is_libur, 'label' => $m->label ?: "M{$mk}"];
            $kumulatifRencana[$mk]   = round($cumR, 2);
            $kumulatifRealisasi[$mk] = round($cumA, 2);
            $deviasi[$mk]            = round($cumA - $cumR, 2);
        }

        $perusahaan = $proyek->perusahaan;

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('rab.pdf.bobot', compact('proyek', 'items', 'minggus', 'bobotMap', 'perMinggu', 'kumulatifRencana', 'kumulatifRealisasi', 'deviasi', 'perusahaan'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('kurva-s-' . $proyek->kode_proyek . '.pdf');
    }

    // ──────────────────────────────────────────────────────────────────
    //  EXPORT — Kurva-S ke Excel
    // ──────────────────────────────────────────────────────────────────
    public function export(Proyek $proyek)
    {
        if (! auth()->user()->can('export-rab')) {
            return redirect()->route('rab.bobot', $proyek)
                ->with('error', 'Anda tidak memiliki akses untuk mengunduh file ini.');
        }

        $items    = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();
        $totalRab = (float) $items->sum('jumlah');
        $minggus  = $proyek->rabMingguProyek()->orderBy('minggu_ke')->get();

        if ($minggus->isEmpty()) {
            return back()->with('error', 'Belum ada data minggu. Setup minggu terlebih dahulu.');
        }

        $allBobot = $proyek->rabBobotMingguan()->get();
        $bobotMap = [];
        foreach ($allBobot as $b) {
            $bobotMap[$b->rab_item_id][$b->minggu_ke] = [
                'rencana'   => (float) $b->rencana,
                'realisasi' => (float) $b->realisasi,
            ];
        }

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Kurva S');

        $totalMinggu = $minggus->count();
        $colStart    = 'F';
        $lastCol     = $this->colLetter(ord($colStart) - ord('A') + $totalMinggu - 1);

        // ── Kop surat ────────────────────────────────────────────────────
        $kopEnd = $this->tulisKopSurat($sheet, $lastCol, $proyek->perusahaan);

        // ── Judul dokumen ─────────────────────────────────────────────────
        $sheet->mergeCells("A{$kopEnd}:{$lastCol}{$kopEnd}");
        $sheet->setCellValue("A{$kopEnd}", 'KURVA - S');
        $sheet->getStyle("A{$kopEnd}")->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $kopEnd++;

        $sheet->mergeCells("A{$kopEnd}:{$lastCol}{$kopEnd}");
        $sheet->setCellValue("A{$kopEnd}", strtoupper($proyek->nama));
        $sheet->getStyle("A{$kopEnd}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $kopEnd++;

        $sheet->mergeCells("A{$kopEnd}:{$lastCol}{$kopEnd}");
        $sheet->setCellValue("A{$kopEnd}", now()->format('Y'));
        $sheet->getStyle("A{$kopEnd}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $kopEnd += 2;

        // ── Header kolom ──────────────────────────────────────────────────
        $h = $kopEnd;
        $sheet->setCellValue("A{$h}", 'No');
        $sheet->setCellValue("B{$h}", 'Deskripsi Pekerjaan');
        $sheet->setCellValue("C{$h}", 'Jumlah (Rp)');
        $sheet->setCellValue("D{$h}", 'Bobot (%)');
        $sheet->setCellValue("E{$h}", 'Rencana/Realisasi');
        foreach ($minggus as $i => $m) {
            $col = $this->colLetter(ord($colStart) - ord('A') + $i);
            $sheet->setCellValue("{$col}{$h}", $m->label ?: "M{$m->minggu_ke}");
            if ($m->is_libur) {
                $sheet->getStyle("{$col}{$h}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFF4444');
                $sheet->getStyle("{$col}{$h}")->getFont()->getColor()->setARGB('FFFFFFFF');
            }
        }
        $sheet->getStyle("A{$h}:{$lastCol}{$h}")->getFont()->setBold(true);
        $sheet->getStyle("A{$h}:{$lastCol}{$h}")->getFill()
            ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFD0D0D0');

        $row = $h + 1;
        $no  = 1;
        // Data per item
        foreach ($items as $item) {
            $bobot = $totalRab > 0 ? round((float) $item->jumlah / $totalRab * 100, 2) : 0;

            // Baris Rencana
            $sheet->setCellValue("A{$row}", $no);
            $sheet->setCellValue("B{$row}", $item->uraian_pekerjaan . ' (' . $item->kategori . ')');
            $sheet->setCellValue("C{$row}", (float) $item->jumlah);
            $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
            $sheet->setCellValue("D{$row}", $bobot . '%');
            $sheet->setCellValue("E{$row}", 'Rencana');
            foreach ($minggus as $i => $m) {
                $mk  = $m->minggu_ke;
                $col = $this->colLetter(ord($colStart) - ord('A') + $i);
                $val = $bobotMap[$item->id][$mk]['rencana'] ?? 0;
                if ($val > 0) $sheet->setCellValue("{$col}{$row}", $val . '%');
            }

            // Baris Realisasi
            $row++;
            $sheet->setCellValue("E{$row}", 'Realisasi');
            $sheet->getStyle("E{$row}")->getFont()->getColor()->setARGB('FFCC0000');
            foreach ($minggus as $i => $m) {
                $mk  = $m->minggu_ke;
                $col = $this->colLetter(ord($colStart) - ord('A') + $i);
                $val = $bobotMap[$item->id][$mk]['realisasi'] ?? 0;
                if ($val > 0) {
                    $sheet->setCellValue("{$col}{$row}", $val . '%');
                    $sheet->getStyle("{$col}{$row}")->getFont()->getColor()->setARGB('FFCC0000');
                }
            }

            $no++;
            $row++;
        }

        // Baris total + kumulatif
        $this->writeFooterRows($sheet, $row, $minggus, $items, $bobotMap, $colStart, $lastCol);

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(40);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(16);
        for ($i = 0; $i < $totalMinggu; $i++) {
            $col = $this->colLetter(ord($colStart) - ord('A') + $i);
            $sheet->getColumnDimension($col)->setWidth(8);
        }

        $filename = 'kurva-s-' . $proyek->kode_proyek . '.xlsx';
        $writer   = new XlsxWriter($spreadsheet);

        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            $filename,
            [
                'Content-Type'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }

    // ──────────────────────────────────────────────────────────────────
    //  HELPERS
    // ──────────────────────────────────────────────────────────────────
    private function colLetter(int $index): string
    {
        $letter = '';
        $index++;
        while ($index > 0) {
            $index--;
            $letter = chr(ord('A') + ($index % 26)) . $letter;
            $index  = intdiv($index, 26);
        }
        return $letter;
    }

    private function writeFooterRows($sheet, int &$row, $minggus, $items, array $bobotMap, string $colStart, string $lastCol): void
    {
        $labels = [
            'rencana_per_minggu'   => ['label' => 'RENCANA PEKERJAAN',            'color' => 'FF000000'],
            'rencana_kumulatif'    => ['label' => 'RENCANA KUMULATIF PEKERJAAN',  'color' => 'FF000000'],
            'realisasi_per_minggu' => ['label' => 'REALISASI PEKERJAAN',          'color' => 'FFCC0000'],
            'realisasi_kumulatif'  => ['label' => 'REALISASI KUMULATIF PEKERJAAN','color' => 'FFCC0000'],
            'deviasi'              => ['label' => 'DEVIASI',                       'color' => 'FF0000CC'],
        ];

        $cumR = 0;
        $cumA = 0;
        $weekData = [];
        foreach ($minggus as $m) {
            $mk = $m->minggu_ke;
            $r  = 0;
            $a  = 0;
            foreach ($items as $item) {
                $r += $bobotMap[$item->id][$mk]['rencana']   ?? 0;
                $a += $bobotMap[$item->id][$mk]['realisasi'] ?? 0;
            }
            $cumR += $r;
            $cumA += $a;
            $weekData[$mk] = [
                'rencana_per_minggu'   => round($r, 2),
                'rencana_kumulatif'    => round($cumR, 2),
                'realisasi_per_minggu' => round($a, 2),
                'realisasi_kumulatif'  => round($cumA, 2),
                'deviasi'              => round($cumA - $cumR, 2),
            ];
        }

        $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getBorders()->getTop()
            ->setBorderStyle(Border::BORDER_MEDIUM);

        foreach ($labels as $key => $meta) {
            $sheet->mergeCells("A{$row}:E{$row}");
            $sheet->setCellValue("A{$row}", $meta['label']);
            $sheet->getStyle("A{$row}")->getFont()->setBold(true)->getColor()->setARGB($meta['color']);
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getFill()
                ->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF5F5F5');

            foreach ($minggus as $i => $m) {
                $mk  = $m->minggu_ke;
                $col = $this->colLetter(ord($colStart) - ord('A') + $i);
                $val = $weekData[$mk][$key];
                if ($val != 0) {
                    $sheet->setCellValue("{$col}{$row}", $val . '%');
                    $sheet->getStyle("{$col}{$row}")->getFont()->getColor()->setARGB($meta['color']);
                } else {
                    $sheet->setCellValue("{$col}{$row}", '0.00%');
                }
            }
            $row++;
        }
    }
}
