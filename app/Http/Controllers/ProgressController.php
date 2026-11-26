<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\ProgressUpdate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProgressController extends Controller
{
    use ExcelKopSurat;
    public function show(Proyek $proyek)
    {
        $updates = $proyek->progressUpdates;

        return view('progress.show', compact('proyek', 'updates'));
    }

    public function kurvaS(Proyek $proyek)
    {
        $updates = $proyek->progressUpdates;

        $sisaHari     = $proyek->tanggal_selesai ? now()->diffInDays($proyek->tanggal_selesai, false) : null;
        $sisaHariInt  = $sisaHari !== null ? (int) max(0, $sisaHari) : null;
        $sisaMinggu   = $sisaHariInt !== null ? intdiv($sisaHariInt, 7) : null;
        $sisaHariBersisa = $sisaHariInt !== null ? $sisaHariInt % 7 : null;

        if ($sisaHariInt !== null && $sisaHariInt <= 0) {
            $sisaLabel = 'Sudah lewat deadline';
        } elseif ($sisaMinggu > 0) {
            $sisaLabel = $sisaMinggu . ' minggu' . ($sisaHariBersisa > 0 ? ' ' . $sisaHariBersisa . ' hari' : '');
        } else {
            $sisaLabel = ($sisaHariInt ?? '-') . ' hari';
        }

        return view('progress.kurva-s', compact('proyek', 'updates', 'sisaLabel'));
    }

    /** Kembalikan semua progress sebagai JSON — dipakai AJAX realtime */
    public function data(Proyek $proyek)
    {
        $updates = $proyek->progressUpdates()->get();
        return response()->json([
            'updates' => $updates->map(fn ($u) => [
                'id'                => $u->id,
                'tanggal'           => $u->tanggal->toDateString(),
                'tanggal_label'     => $u->tanggal->translatedFormat('d M Y'),
                'rencana_percent'   => (float) $u->rencana_percent,
                'realisasi_percent' => (float) $u->realisasi_percent,
                'keterangan'        => $u->keterangan,
                'update_url'        => route('progress.update', [$proyek, $u]),
                'delete_url'        => route('progress.destroy', [$proyek, $u]),
            ]),
        ]);
    }

    public function export(Proyek $proyek)
    {
        $this->authorize('manage-progress');
        $updates = $proyek->progressUpdates;

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Progress');

        // Kop surat partner proyek
        $row = $this->tulisKopSurat($sheet, 'D', $proyek->perusahaan);

        // Judul
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("A{$row}", 'LAPORAN MONITORING PROGRESS');
        $sheet->getStyle("A{$row}")->applyFromArray(['font' => ['bold' => true, 'size' => 13], 'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]]);
        $row++;
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("A{$row}", strtoupper($proyek->nama) . ' — ' . $proyek->kode_proyek);
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row += 2;

        // Header
        $headers = ['A' => 'Tanggal', 'B' => 'Rencana (%)', 'C' => 'Realisasi (%)', 'D' => 'Keterangan'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValue("{$col}{$row}", $header);
            $sheet->getStyle("{$col}{$row}")->getFont()->setBold(true);
        }
        $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);
        $row++;

        // Data
        foreach ($updates as $update) {
            $sheet->setCellValue("A{$row}", $update->tanggal->toDateString());
            $sheet->setCellValue("B{$row}", (int) $update->rencana_percent);
            $sheet->setCellValue("C{$row}", (int) $update->realisasi_percent);
            $sheet->setCellValue("D{$row}", $update->keterangan ?? '');
            $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            ]);
            $row++;
        }

        // Auto-size kolom
        foreach (['A', 'B', 'C', 'D'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'progress-' . $proyek->kode_proyek . '.xlsx';
        $writer = new XlsxWriter($spreadsheet);

        return response()->streamDownload(
            function () use ($writer) { $writer->save('php://output'); },
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }

    public function pdf(Proyek $proyek)
    {
        $this->authorize('manage-progress');
        $updates = $proyek->progressUpdates;

        return Pdf::loadView('progress.pdf', compact('proyek', 'updates'))
            ->setPaper('a4', 'portrait')
            ->download('progress-' . $proyek->kode_proyek . '.pdf');
    }

    public function import(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-progress');
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ]);

        $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        // Lewati baris pertama (header)
        foreach (array_slice($rows, 1) as $row) {
            $tanggal    = trim((string) ($row[0] ?? ''));
            $rencana    = (int) ($row[1] ?? 0);
            $realisasi  = (int) ($row[2] ?? 0);
            $keterangan = trim((string) ($row[3] ?? '')) ?: null;

            if ($tanggal === '') continue;

            ProgressUpdate::updateOrCreate(
                ['proyek_id' => $proyek->id, 'tanggal' => $tanggal],
                [
                    'rencana_percent'   => $rencana,
                    'realisasi_percent' => $realisasi,
                    'keterangan'        => $keterangan,
                    'created_by'        => auth()->id(),
                ]
            );
        }

        $latest = $proyek->progressUpdates()->reorder()->orderByDesc('tanggal')->first();
        $proyek->update(['progress_percent' => $latest?->realisasi_percent ?? 0]);

        return back()->with('success', 'Data progress berhasil diimpor.');
    }

    public function store(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-progress');
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'rencana_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'realisasi_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);
        $data['proyek_id'] = $proyek->id;
        $data['created_by'] = auth()->id();

        $update = ProgressUpdate::create($data);
        $proyek->update(['progress_percent' => $data['realisasi_percent']]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Update progress berhasil disimpan.',
                'update'  => [
                    'id'                => $update->id,
                    'tanggal'           => $update->tanggal->toDateString(),
                    'tanggal_label'     => $update->tanggal->translatedFormat('d M Y'),
                    'rencana_percent'   => (float) $update->rencana_percent,
                    'realisasi_percent' => (float) $update->realisasi_percent,
                    'keterangan'        => $update->keterangan,
                    'update_url'        => route('progress.update', [$proyek, $update]),
                    'delete_url'        => route('progress.destroy', [$proyek, $update]),
                ],
            ]);
        }

        return back()->with('success', 'Update progress berhasil disimpan.');
    }

    public function update(Request $request, Proyek $proyek, ProgressUpdate $progress)
    {
        $this->authorize('manage-progress');
        abort_unless((int) $progress->proyek_id === (int) $proyek->id, 404);
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'rencana_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'realisasi_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $progress->update($data);
        $this->syncProyekProgress($proyek);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Update progress berhasil diperbarui.',
                'update'  => [
                    'id'                => $progress->id,
                    'tanggal'           => $progress->tanggal->toDateString(),
                    'tanggal_label'     => $progress->tanggal->translatedFormat('d M Y'),
                    'rencana_percent'   => (float) $progress->rencana_percent,
                    'realisasi_percent' => (float) $progress->realisasi_percent,
                    'keterangan'        => $progress->keterangan,
                    'update_url'        => route('progress.update', [$proyek, $progress]),
                    'delete_url'        => route('progress.destroy', [$proyek, $progress]),
                ],
            ]);
        }

        return back()->with('success', 'Update progress berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek, ProgressUpdate $progress)
    {
        $this->authorize('manage-progress');
        abort_unless((int) $progress->proyek_id === (int) $proyek->id, 404);
        $progress->delete();
        $this->syncProyekProgress($proyek);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Data progress berhasil dihapus.']);
        }

        return back()->with('success', 'Update progress berhasil dihapus.');
    }

    /**
     * progress_percent pada tabel proyeks harus selalu mengikuti update progress
     * (realisasi) TERBARU berdasarkan tanggal — bukan sekadar entri yang terakhir
     * disimpan — supaya tetap konsisten walau Admin/PM mengedit atau menghapus
     * data progress yang bukan yang paling baru (dipakai juga sebagai sumber Kurva S).
     */
    private function syncProyekProgress(Proyek $proyek): void
    {
        // PENTING: relasi progressUpdates() pada model Proyek sudah didefinisikan dengan
        // ->orderBy('tanggal') bawaan. Tanpa reorder(), orderByDesc() di bawah ini akan
        // MENUMPUK menjadi "order by tanggal asc, tanggal desc" (bug nyata yang sempat
        // ditemukan & diperbaiki saat testing) — bukan menggantikannya.
        $terbaru = $proyek->progressUpdates()->reorder()->orderByDesc('tanggal')->first();
        $proyek->update(['progress_percent' => $terbaru?->realisasi_percent ?? 0]);
    }
}
