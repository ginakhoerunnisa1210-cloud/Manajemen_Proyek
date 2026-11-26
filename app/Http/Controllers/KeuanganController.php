<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\KeuanganTransaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class KeuanganController extends Controller
{
    use ExcelKopSurat;
    public function index(Request $request)
    {
        $this->authorize('access-keuangan');

        $transaksis = $this->scopedQuery()->with('proyek')
            ->when($request->jenis, fn ($q) => $q->where('jenis', $request->jenis))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->latest('tanggal')
            ->paginate(15);

        $totalPemasukan = $this->scopedQuery()->where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = $this->scopedQuery()->where('jenis', 'pengeluaran')->sum('jumlah');
        $yearTransactions = $this->scopedQuery()->whereYear('tanggal', now()->year)->get(['tanggal', 'jumlah', 'jenis', 'kategori', 'foto_nota_path']);
        $monthlyPengeluaran = array_fill(1, 12, 0);
        foreach ($yearTransactions->where('jenis', 'pengeluaran') as $transaction) {
            $monthlyPengeluaran[$transaction->tanggal->month] += (float) $transaction->jumlah;
        }
        $categoryPengeluaran = $yearTransactions->where('jenis', 'pengeluaran')->groupBy('kategori')->map(fn ($items) => $items->sum('jumlah'))->sortDesc();
        $receiptUploads = $yearTransactions->whereNotNull('foto_nota_path')->take(4);

        return view('keuangan.index', compact('transaksis', 'totalPemasukan', 'totalPengeluaran', 'monthlyPengeluaran', 'categoryPengeluaran', 'receiptUploads'));
    }

    public function export(Request $request)
    {
        $this->authorize('access-keuangan');
        $transaksis = $this->scopedQuery()
            ->with('proyek')
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->latest('tanggal')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Keuangan');

        // Kop surat — pakai partner proyek jika filter proyek aktif, fallback ke pengaturan
        $partner = null;
        if ($request->proyek_id) {
            $partner = \App\Models\Proyek::find($request->proyek_id)?->perusahaan;
        }
        $row = $this->tulisKopSurat($sheet, 'F', $partner);

        // Judul
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", 'LAPORAN KEUANGAN');
        $sheet->getStyle("A{$row}")->applyFromArray(['font' => ['bold' => true, 'size' => 13], 'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]]);
        $row++;
        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", now()->format('Y'));
        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $row += 2;

        // Header
        $headers = ['A' => 'Tanggal', 'B' => 'Proyek', 'C' => 'Jenis', 'D' => 'Kategori', 'E' => 'Jumlah (Rp)', 'F' => 'Keterangan'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValue("{$col}{$row}", $header);
            $sheet->getStyle("{$col}{$row}")->getFont()->setBold(true);
        }
        $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE0E0E0']],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);
        $row++;

        // Data
        foreach ($transaksis as $item) {
            $sheet->setCellValue("A{$row}", $item->tanggal->toDateString());
            $sheet->setCellValue("B{$row}", $item->proyek->nama ?? 'Global');
            $sheet->setCellValue("C{$row}", $item->jenis);
            $sheet->setCellValue("D{$row}", $item->kategori);
            $sheet->setCellValue("E{$row}", (float) $item->jumlah);
            $sheet->setCellValue("F{$row}", $item->keterangan ?? '');
            $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode('"Rp "#,##0.00');
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            ]);
            $row++;
        }

        // Auto-size kolom
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'keuangan-' . now()->format('Ymd-His') . '.xlsx';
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

    public function pdf(Request $request)
    {
        $this->authorize('access-keuangan');
        $transaksis = $this->scopedQuery()
            ->with('proyek')
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->latest('tanggal')
            ->get();

        $partner = $request->proyek_id ? \App\Models\Proyek::find($request->proyek_id)?->perusahaan : null;

        return Pdf::loadView('keuangan.pdf', compact('transaksis', 'partner'))
            ->setPaper('a4', 'portrait')
            ->download('keuangan-' . now()->format('Ymd-His') . '.pdf');
    }

    public function store(Request $request)
    {
        $this->authorize('manage-keuangan');
        $data = $request->validate([
            'proyek_id' => ['nullable', 'exists:proyeks,id'],
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string'],
            'jumlah' => ['required', 'numeric'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'nama_toko' => ['nullable', 'string', 'max:255'],
            'ocr_raw_text' => ['nullable', 'string'],
            // Foto nota opsional: hasil upload+OCR dari Tahap 7, atau transaksi tanpa nota.
            'foto_nota' => ['nullable', 'image', 'max:5120'],
        ]);
        $this->assertProjectAccess($data['proyek_id'] ?? null);
        $data['created_by'] = auth()->id();

        if ($request->hasFile('foto_nota')) {
            $data['foto_nota_path'] = $request->file('foto_nota')->store('nota', 'public');
        }
        unset($data['foto_nota']);

        KeuanganTransaksi::create($data);

        return back()->with('success', 'Transaksi keuangan berhasil dicatat.');
    }

    /**
     * Detail transaksi — menampilkan kembali foto nota yang tersimpan (Tahap 7 poin 8).
     */
    public function show(KeuanganTransaksi $keuangan)
    {
        $this->authorize('access-keuangan');
        $this->assertProjectAccess($keuangan->proyek_id);
        $keuangan->load('proyek', 'pembuat');
        return view('keuangan.show', ['transaksi' => $keuangan]);
    }

    public function edit(KeuanganTransaksi $keuangan)
    {
        $this->authorize('manage-keuangan');
        $this->assertProjectAccess($keuangan->proyek_id);
        return view('keuangan.edit', ['transaksi' => $keuangan]);
    }

    public function update(Request $request, KeuanganTransaksi $keuangan)
    {
        $this->authorize('manage-keuangan');
        $data = $request->validate([
            'proyek_id' => ['nullable', 'exists:proyeks,id'],
            'jenis' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string'],
            'jumlah' => ['required', 'numeric'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'nama_toko' => ['nullable', 'string', 'max:255'],
            'foto_nota' => ['nullable', 'image', 'max:5120'],
        ]);

        $this->assertProjectAccess($keuangan->proyek_id);
        $this->assertProjectAccess($data['proyek_id'] ?? null);
        if ($request->hasFile('foto_nota')) {
            $data['foto_nota_path'] = $request->file('foto_nota')->store('nota', 'public');
        }
        unset($data['foto_nota']);

        $keuangan->update($data);

        return redirect()->route('keuangan.show', $keuangan)->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(KeuanganTransaksi $keuangan)
    {
        $this->authorize('manage-keuangan');
        $this->assertProjectAccess($keuangan->proyek_id);
        $keuangan->delete();

        return redirect()->route('keuangan.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function scopedQuery()
    {
        $user = auth()->user();

        // Owner: lihat semua transaksi
        if ($user->isOwner()) {
            return KeuanganTransaksi::query();
        }

        // Admin: hanya transaksi proyek yang dia kelola + transaksi global (tanpa proyek)
        if ($user->isAdmin()) {
            $projectIds = $user->proyekSebagaiAdmin()->pluck('proyeks.id');
            return KeuanganTransaksi::where(function ($query) use ($projectIds) {
                $query->whereNull('proyek_id')->orWhereIn('proyek_id', $projectIds);
            });
        }

        // Project Manager: hanya transaksi proyek yang dia pimpin
        if ($user->isProjectManager()) {
            $projectIds = \App\Models\Proyek::where('project_manager_id', $user->id)->pluck('id');
            return KeuanganTransaksi::whereIn('proyek_id', $projectIds);
        }

        return KeuanganTransaksi::query();
    }

    private function assertProjectAccess(?int $projectId): void
    {
        if (auth()->user()->isAdmin() && $projectId !== null) {
            abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($projectId)->exists(), 403);
        }
    }
}
