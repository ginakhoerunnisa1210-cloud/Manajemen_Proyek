<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\Proyek;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class RabRekapController extends Controller
{
    use ExcelKopSurat;

    public function show(Proyek $proyek)
    {
        $items = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();

        $grouped = $items->groupBy('kategori')->map(function ($rows, $kategori) {
            return [
                'kategori' => $kategori,
                'items'    => $rows,
                'subtotal' => $rows->sum('jumlah'),
            ];
        })->values();

        $totalRab         = $items->sum('jumlah');
        $totalRabBulatkan = ceil($totalRab / 1000) * 1000;
        $totalRealisasi   = $proyek->keuanganTransaksis()->where('jenis', 'pengeluaran')->sum('jumlah');

        return view('rab.rekap', compact(
            'proyek', 'grouped', 'totalRab', 'totalRabBulatkan', 'totalRealisasi'
        ));
    }

    public function pdf(Proyek $proyek)
    {
        $items            = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();
        $grouped          = $items->groupBy('kategori')->map(fn ($rows, $k) => ['kategori' => $k, 'items' => $rows, 'subtotal' => $rows->sum('jumlah')])->values();
        $totalRab         = $items->sum('jumlah');
        $totalRabBulatkan = ceil($totalRab / 1000) * 1000;
        $perusahaan       = $proyek->perusahaan;

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('rab.pdf.rekap', compact('proyek', 'grouped', 'totalRab', 'totalRabBulatkan', 'perusahaan'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('rekap-rab-' . $proyek->kode_proyek . '.pdf');
    }

    public function export(Proyek $proyek)
    {
        $this->authorize('manage-rab');

        $items    = $proyek->rabItems()->orderBy('kategori')->orderBy('uraian_pekerjaan')->get();
        $grouped  = $items->groupBy('kategori');
        $totalRab = $items->sum('jumlah');

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap RAB');

        // ── Kop surat ────────────────────────────────────────────────────
        $row = $this->tulisKopSurat($sheet, 'C', $proyek->perusahaan);

        // ── Judul dokumen ─────────────────────────────────────────────────
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("A{$row}", 'REKAPITULASI RENCANA ANGGARAN BIAYA');
        $sheet->getStyle("A{$row}")->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $row++;

        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("A{$row}", strtoupper($proyek->nama));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row++;

        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("A{$row}", now()->format('Y'));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $row += 2; // baris kosong

        // ── Header tabel ──────────────────────────────────────────────────
        $headerRow = $row;
        $sheet->setCellValue("A{$headerRow}", 'No');
        $sheet->setCellValue("B{$headerRow}", 'Deskripsi Pekerjaan');
        $sheet->setCellValue("C{$headerRow}", 'Jumlah (Rp)');
        $sheet->getStyle("A{$headerRow}:C{$headerRow}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $row++;

        $grupNo = 'A';
        foreach ($grouped as $kategori => $rows) {
            // Baris kelompok
            $sheet->setCellValue("A{$row}", $grupNo);
            $sheet->setCellValue("B{$row}", strtoupper($kategori));
            $sheet->getStyle("A{$row}:C{$row}")->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF0F0F0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $row++;

            $subNo = 'I';
            foreach ($rows as $item) {
                $sheet->setCellValue("A{$row}", $subNo);
                $sheet->setCellValue("B{$row}", $item->uraian_pekerjaan);
                $sheet->setCellValue("C{$row}", (float) $item->jumlah);
                $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
                $sheet->getStyle("A{$row}:C{$row}")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $row++;
                $subNo = $this->nextRomanNumeral($subNo);
            }

            // Subtotal
            $subtotal = $rows->sum('jumlah');
            $sheet->setCellValue("B{$row}", "Rp");
            $sheet->setCellValue("C{$row}", (float) $subtotal);
            $sheet->getStyle("B{$row}:C{$row}")->applyFromArray([
                'font'    => ['bold' => true],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
            $row++;

            $grupNo = chr(ord($grupNo) + 1);
        }

        // TOTAL
        $sheet->setCellValue("B{$row}", 'TOTAL');
        $sheet->setCellValue("C{$row}", (float) $totalRab);
        $sheet->getStyle("B{$row}:C{$row}")->applyFromArray([
            'font'    => ['bold' => true, 'size' => 11],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
        $row++;

        // DIBULATKAN
        $sheet->setCellValue("B{$row}", 'DIBULATKAN');
        $sheet->setCellValue("C{$row}", (float) ceil($totalRab / 1000) * 1000);
        $sheet->getStyle("B{$row}:C{$row}")->applyFromArray([
            'font'    => ['bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
        $row += 2;

        // Catatan
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("A{$row}", 'Note : Nilai RAB dapat berubah berdasarkan keadaan lapangan, gambar desain dan gambar kerja baru yang sudah disetujui');
        $sheet->getStyle("A{$row}")->applyFromArray([
            'font'      => ['italic' => true, 'size' => 9],
            'alignment' => ['wrapText' => true],
        ]);
        $sheet->getRowDimension($row)->setRowHeight(28);

        // Column widths
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setWidth(26);

        $filename = 'rekap-rab-' . $proyek->kode_proyek . '.xlsx';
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

    private function nextRomanNumeral(string $current): string
    {
        $map = ['I' => 'II', 'II' => 'III', 'III' => 'IV', 'IV' => 'V',
                'V' => 'VI', 'VI' => 'VII', 'VII' => 'VIII', 'VIII' => 'IX', 'IX' => 'X'];
        return $map[$current] ?? ($current . 'I');
    }
}
