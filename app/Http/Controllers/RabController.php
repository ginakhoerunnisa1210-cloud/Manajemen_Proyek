<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\Proyek;
use App\Models\RabItem;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\IOFactory;

class RabController extends Controller
{
    use ExcelKopSurat;
    public function show(Proyek $proyek, Request $request)
    {
        $rabItems = $proyek->rabItems()
            ->when($request->search, function ($q) use ($request) {
                $q->where('uraian_pekerjaan', 'like', "%{$request->search}%")
                  ->orWhere('kategori', 'like', "%{$request->search}%");
            })
            ->orderBy('kategori')
            ->get();
        // Total RAB & breakdown kategori selalu dihitung dari SELURUH item (tanpa filter search),
        // supaya ringkasan biaya tidak berubah-ubah cuma karena user sedang mencari sesuatu.
        $semuaRabItems = $proyek->rabItems()->get();
        $totalRab = $semuaRabItems->sum('jumlah');
        $totalRealisasi = $proyek->keuanganTransaksis()->where('jenis', 'pengeluaran')->sum('jumlah');
        $sisaBudget = max(0, $totalRab - $totalRealisasi);
        $persenTerpakai = $totalRab > 0 ? round(($totalRealisasi / $totalRab) * 100) : 0;

        // Breakdown nilai RAB per kategori — data asli, dipakai untuk menggantikan
        // grafik tren bulanan dummy yang sebelumnya statis/hardcoded.
        $rabPerKategori = $semuaRabItems->groupBy('kategori')->map(fn ($items) => $items->sum('jumlah'));
        $maxKategoriValue = $rabPerKategori->max() ?: 1;

        return view('rab.show', compact(
            'proyek', 'rabItems', 'totalRab', 'totalRealisasi', 'sisaBudget', 'persenTerpakai',
            'rabPerKategori', 'maxKategoriValue'
        ));
    }

    public function pdf(Proyek $proyek)
    {
        $items    = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();
        $totalRab = $items->sum('jumlah');
        $perusahaan = $proyek->perusahaan;

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('rab.pdf.show', compact('proyek', 'items', 'totalRab', 'perusahaan'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('rab-' . $proyek->kode_proyek . '.pdf');
    }

    public function export(Proyek $proyek)
    {
        $this->authorize('export-rab');
        $items = $proyek->rabItems()->orderBy('kategori')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('RAB');

        // ── Kop surat ────────────────────────────────────────────────────
        $row = $this->tulisKopSurat($sheet, 'F', $proyek->perusahaan);

        // ── Judul dokumen ─────────────────────────────────────────────────
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", 'RENCANA ANGGARAN BIAYA (RAB)');
        $sheet->getStyle("A{$row}")->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $row++;

        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", strtoupper($proyek->nama));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", now()->format('Y'));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row += 2;

        // ── Header tabel ──────────────────────────────────────────────────
        $headers = ['A' => 'Kategori', 'B' => 'Uraian Pekerjaan', 'C' => 'Volume',
                    'D' => 'Satuan', 'E' => 'Harga Satuan (Rp)', 'F' => 'Jumlah (Rp)'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValue("{$col}{$row}", $header);
        }
        $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
            'font'    => ['bold' => true],
            'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $row++;

        // ── Data ──────────────────────────────────────────────────────────
        foreach ($items as $item) {
            $sheet->setCellValue("A{$row}", $item->kategori);
            $sheet->setCellValue("B{$row}", $item->uraian_pekerjaan);
            $sheet->setCellValue("C{$row}", (float) $item->volume);
            $sheet->setCellValue("D{$row}", $item->satuan);
            $sheet->setCellValue("E{$row}", (float) $item->harga_satuan);
            $sheet->setCellValue("F{$row}", (float) $item->jumlah);
            $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
            $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $row++;
        }

        // Total
        $total = $items->sum('jumlah');
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->setCellValue("F{$row}", (float) $total);
        $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
            'font'    => ['bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(28);
        $sheet->getColumnDimension('B')->setWidth(42);
        $sheet->getColumnDimension('C')->setWidth(10);
        $sheet->getColumnDimension('D')->setWidth(8);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(24);

        $filename = 'rab-' . $proyek->kode_proyek . '.xlsx';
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

    public function import(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-rab');
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ]);

        $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        // Lewati baris pertama (header)
        foreach (array_slice($rows, 1) as $row) {
            $kategori       = trim((string) ($row[0] ?? ''));
            $uraian         = trim((string) ($row[1] ?? ''));
            $volume         = (float) ($row[2] ?? 0);
            $satuan         = trim((string) ($row[3] ?? ''));
            $harga_satuan   = (float) ($row[4] ?? 0);

            if ($uraian === '') continue;

            RabItem::updateOrCreate(
                ['proyek_id' => $proyek->id, 'uraian_pekerjaan' => $uraian],
                ['kategori' => $kategori, 'volume' => $volume, 'satuan' => $satuan, 'harga_satuan' => $harga_satuan]
            );
        }

        return back()->with('success', 'Data RAB berhasil diimpor.');
    }

    public function store(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-rab');
        $data = $request->validate([
            'kategori' => ['required', 'string'],
            'uraian_pekerjaan' => ['required', 'string'],
            'volume' => ['required', 'numeric'],
            'satuan' => ['nullable', 'string'],
            'harga_satuan' => ['required', 'numeric'],
        ]);
        $data['proyek_id'] = $proyek->id;

        RabItem::create($data);

        return back()->with('success', 'Item RAB berhasil ditambahkan.');
    }

    public function update(Request $request, Proyek $proyek, RabItem $rabItem)
    {
        $this->authorize('manage-rab');
        abort_unless((int) $rabItem->proyek_id === (int) $proyek->id, 404);
        $data = $request->validate([
            'kategori' => ['required', 'string'],
            'uraian_pekerjaan' => ['required', 'string'],
            'volume' => ['required', 'numeric'],
            'satuan' => ['nullable', 'string'],
            'harga_satuan' => ['required', 'numeric'],
        ]);

        $rabItem->update($data);

        return back()->with('success', 'Item RAB berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek, RabItem $rabItem)
    {
        $this->authorize('manage-rab');
        abort_unless((int) $rabItem->proyek_id === (int) $proyek->id, 404);
        $rabItem->delete();
        return back()->with('success', 'Item RAB berhasil dihapus.');
    }
}
