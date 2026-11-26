<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Perusahaan;
use App\Models\PengaturanPerusahaan;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

/**
 * Trait untuk menyisipkan kop surat perusahaan/partner ke worksheet Excel.
 *
 * Struktur kop (mengikuti dokumen PT. Sofwan Land):
 *   Kolom A  : Logo perusahaan
 *   Kolom B+ : Nama perusahaan (bold) | Alamat | Telp + Website | NPWP
 *   Baris 5  : Garis pemisah
 *   Baris 6  : Kosong
 *   Baris 7+ : Konten dokumen
 */
trait ExcelKopSurat
{
    /**
     * Tulis kop surat ke worksheet.
     *
     * @param  Worksheet       $sheet
     * @param  string          $lastCol   Kolom paling kanan, e.g. 'F'
     * @param  Perusahaan|null $partner   Perusahaan/partner proyek (opsional)
     * @return int  Baris pertama setelah kop
     */
    protected function tulisKopSurat(Worksheet $sheet, string $lastCol = 'F', ?Perusahaan $partner = null): int
    {
        if ($partner) {
            $nama    = $partner->nama;
            $alamat  = $partner->alamat ?? '';
            $telepon = $partner->telepon ?? '';
            $website = $partner->website ?? '';
            $npwp    = $partner->npwp ?? '';
            $logo    = $partner->logo_path
                        ? public_path('storage/' . $partner->logo_path)
                        : null;
        } else {
            $p       = PengaturanPerusahaan::current();
            $nama    = $p->nama_perusahaan;
            $alamat  = $p->alamat ?? '';
            $telepon = $p->telepon ?? '';
            $website = '';
            $npwp    = $p->npwp ?? '';
            $logo    = $p->logo_path
                        ? storage_path('app/public/' . $p->logo_path)
                        : null;
        }

        $namaCol = 'B';

        // Baris 1: Nama perusahaan
        $sheet->mergeCells("{$namaCol}1:{$lastCol}1");
        $sheet->setCellValue("{$namaCol}1", strtoupper($nama));
        $sheet->getStyle("{$namaCol}1")->applyFromArray([
            'font' => ['bold' => true, 'size' => 14],
        ]);

        // Baris 2–4: Alamat, Telp/Website, NPWP
        [$al1, $al2] = $this->splitAlamat($alamat);
        $sheet->mergeCells("{$namaCol}2:{$lastCol}2");
        $sheet->setCellValue("{$namaCol}2", $al1);
        $sheet->getStyle("{$namaCol}2")->applyFromArray(['font' => ['size' => 9]]);

        $baris3Parts = array_filter([$al2, $website ?: null, $telepon ? 'Telp. ' . $telepon : null]);
        $sheet->mergeCells("{$namaCol}3:{$lastCol}3");
        $sheet->setCellValue("{$namaCol}3", implode('  ', $baris3Parts));
        $sheet->getStyle("{$namaCol}3")->applyFromArray(['font' => ['size' => 9]]);

        if ($npwp) {
            $sheet->mergeCells("{$namaCol}4:{$lastCol}4");
            $sheet->setCellValue("{$namaCol}4", 'Nomor NPWP : ' . $npwp);
            $sheet->getStyle("{$namaCol}4")->applyFromArray(['font' => ['size' => 9]]);
        }

        // Baris 5: Garis pemisah
        $sheet->getStyle("A5:{$lastCol}5")->applyFromArray([
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);

        // Logo
        if ($logo && file_exists($logo)) {
            try {
                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription($nama);
                $drawing->setPath($logo);
                $drawing->setHeight(60);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(4);
                $drawing->setOffsetY(4);
                $drawing->setWorksheet($sheet);
            } catch (\Throwable) { /* skip */ }
        }

        foreach ([1 => 18, 2 => 13, 3 => 13, 4 => 13, 5 => 6, 6 => 6] as $r => $h) {
            $sheet->getRowDimension($r)->setRowHeight($h);
        }
        $sheet->getColumnDimension('A')->setWidth(14);

        return 7;
    }

    private function splitAlamat(string $alamat): array
    {
        $alamat = trim($alamat);
        if (empty($alamat)) return ['', ''];
        if (str_contains($alamat, "\n")) {
            $parts = array_map('trim', explode("\n", $alamat, 2));
            return [$parts[0], $parts[1] ?? ''];
        }
        if (strlen($alamat) > 80) {
            $pos = strrpos(substr($alamat, 0, 60), ' ') ?: 60;
            return [trim(substr($alamat, 0, $pos)), trim(substr($alamat, $pos))];
        }
        return [$alamat, ''];
    }
}
