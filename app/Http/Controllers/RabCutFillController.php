<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\Proyek;
use App\Models\RabCutFillItem;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RabCutFillController extends Controller
{
    use ExcelKopSurat;

    public function show(Proyek $proyek)
    {
        $items = $proyek->rabCutFillItems()
            ->orderBy('kelompok')
            ->orderBy('id')
            ->get();

        $grouped = $items->groupBy('kelompok')->map(function ($rows) {
            return [
                'nama_kelompok' => $rows->first()->nama_kelompok,
                'items'         => $rows,
                'subtotal'      => $rows->sum('jumlah'),
            ];
        });

        $total         = $items->sum('jumlah');
        $totalBulatkan = ceil($total / 1000) * 1000;

        $kelompokOptions = [
            'I'   => 'PEK. PERSIAPAN',
            'II'  => 'PEK. PENGUKURAN',
            'III' => 'PEK. CUT AND FILL',
            'IV'  => 'PEK. PEMBUATAN RETAINING WALL',
        ];

        return view('rab.cut-fill', compact(
            'proyek', 'grouped', 'total', 'totalBulatkan', 'kelompokOptions'
        ));
    }

    public function store(Request $request, Proyek $proyek)
    {
        $this->authorize('manage-rab');

        $data = $request->validate([
            'kelompok'         => ['required', 'string', 'max:10'],
            'nama_kelompok'    => ['required', 'string', 'max:100'],
            'uraian_pekerjaan' => ['required', 'string'],
            'qty'              => ['required', 'numeric', 'min:0'],
            'satuan'           => ['nullable', 'string', 'max:20'],
            'harga_satuan'     => ['required', 'numeric', 'min:0'],
        ]);

        $data['proyek_id'] = $proyek->id;
        RabCutFillItem::create($data);

        return back()->with('success', 'Item RAB Cut and Fill berhasil ditambahkan.');
    }

    public function update(Request $request, Proyek $proyek, RabCutFillItem $cutFillItem)
    {
        $this->authorize('manage-rab');
        abort_unless((int) $cutFillItem->proyek_id === (int) $proyek->id, 404);

        $data = $request->validate([
            'kelompok'         => ['required', 'string', 'max:10'],
            'nama_kelompok'    => ['required', 'string', 'max:100'],
            'uraian_pekerjaan' => ['required', 'string'],
            'qty'              => ['required', 'numeric', 'min:0'],
            'satuan'           => ['nullable', 'string', 'max:20'],
            'harga_satuan'     => ['required', 'numeric', 'min:0'],
        ]);

        $cutFillItem->update($data);

        return back()->with('success', 'Item RAB Cut and Fill berhasil diperbarui.');
    }

    public function destroy(Proyek $proyek, RabCutFillItem $cutFillItem)
    {
        $this->authorize('manage-rab');
        abort_unless((int) $cutFillItem->proyek_id === (int) $proyek->id, 404);
        $cutFillItem->delete();

        return back()->with('success', 'Item berhasil dihapus.');
    }

    public function pdf(Proyek $proyek)
    {
        $items         = $proyek->rabCutFillItems()->orderBy('kelompok')->orderBy('id')->get();
        $grouped       = $items->groupBy('kelompok')->map(fn ($rows) => ['nama_kelompok' => $rows->first()->nama_kelompok, 'items' => $rows, 'subtotal' => $rows->sum('jumlah')]);
        $total         = $items->sum('jumlah');
        $totalBulatkan = ceil($total / 1000) * 1000;
        $perusahaan    = $proyek->perusahaan;

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('rab.pdf.cut-fill', compact('proyek', 'grouped', 'total', 'totalBulatkan', 'perusahaan'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('rab-cut-fill-' . $proyek->kode_proyek . '.pdf');
    }

    public function export(Proyek $proyek)
    {
        $this->authorize('manage-rab');

        $items   = $proyek->rabCutFillItems()->orderBy('kelompok')->orderBy('id')->get();
        $grouped = $items->groupBy('kelompok');
        $total   = $items->sum('jumlah');

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('RAB Cut and Fill');

        // ── Kop surat ────────────────────────────────────────────────────
        $row = $this->tulisKopSurat($sheet, 'F', $proyek->perusahaan);

        // ── Judul dokumen ─────────────────────────────────────────────────
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", 'RENCANA ANGGARAN BIAYA');
        $sheet->getStyle("A{$row}")->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $row++;

        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", 'BIAYA CUT AND FILL LAHAN');
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", strtoupper($proyek->nama));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", now()->format('Y'));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row += 2;

        // ── Header kolom ──────────────────────────────────────────────────
        $headerRow = $row;
        $headers   = ['A' => 'No', 'B' => 'Deskripsi Pekerjaan', 'C' => 'Qty', 'D' => 'Unit', 'E' => 'Harga Satuan (Rp)', 'F' => 'Jumlah (Rp)'];
        foreach ($headers as $col => $label) {
            $sheet->setCellValue("{$col}{$headerRow}", $label);
        }
        $sheet->getStyle("A{$headerRow}:F{$headerRow}")->applyFromArray([
            'font'    => ['bold' => true],
            'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $row++;

        foreach ($grouped as $kelompok => $rows) {
            $namaKelompok = $rows->first()->nama_kelompok;

            // Header kelompok
            $sheet->setCellValue("A{$row}", $kelompok);
            $sheet->setCellValue("B{$row}", strtoupper($namaKelompok));
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font'    => ['bold' => true],
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF0F0F0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $row++;

            $no = 1;
            foreach ($rows as $item) {
                $sheet->setCellValue("A{$row}", $no);
                $sheet->setCellValue("B{$row}", $item->uraian_pekerjaan);
                $sheet->setCellValue("C{$row}", (float) $item->qty);
                $sheet->setCellValue("D{$row}", $item->satuan);
                $sheet->setCellValue("E{$row}", (float) $item->harga_satuan);
                $sheet->setCellValue("F{$row}", (float) $item->jumlah);
                $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0');
                $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
                $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $no++;
                $row++;
            }

            // Subtotal
            $subtotal = $rows->sum('jumlah');
            $sheet->mergeCells("A{$row}:E{$row}");
            $sheet->setCellValue("A{$row}", "JUMLAH {$kelompok}");
            $sheet->setCellValue("F{$row}", (float) $subtotal);
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font'      => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
            $row++;
        }

        // Total akhir
        $sheet->mergeCells("A{$row}:E{$row}");
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->setCellValue("F{$row}", (float) $total);
        $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
            'font'    => ['bold' => true, 'size' => 11],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(42);
        $sheet->getColumnDimension('C')->setWidth(10);
        $sheet->getColumnDimension('D')->setWidth(8);
        $sheet->getColumnDimension('E')->setWidth(20);
        $sheet->getColumnDimension('F')->setWidth(24);

        $filename = 'rab-cut-fill-' . $proyek->kode_proyek . '.xlsx';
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
}
