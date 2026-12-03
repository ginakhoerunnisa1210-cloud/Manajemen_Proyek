<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Proyek;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class DokumentasiController extends Controller
{
    public function serveFile(string $filename)
    {
        // Cari file di public/storage/dokumentasi (path langsung, tidak lewat symlink)
        $path = public_path('storage/dokumentasi/' . $filename);

        if (! file_exists($path)) {
            abort(404);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';
        return response()->file($path, ['Content-Type' => $mime]);
    }

    public function index(Request $request)
    {
        $dokumens = Dokumentasi::with('proyek')
            ->when(auth()->user()->isAdmin(), fn ($q) => $q->whereIn('proyek_id', auth()->user()->proyekSebagaiAdmin()->pluck('proyeks.id')))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->when($request->kategori, fn ($q) => $q->where('kategori', $request->kategori))
            ->latest('tanggal')
            ->paginate(20);

        $proyeks = auth()->user()->isAdmin() ? auth()->user()->proyekSebagaiAdmin()->orderBy('nama')->get() : Proyek::orderBy('nama')->get();

        return view('dokumentasi.index', compact('dokumens', 'proyeks'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-dokumentasi');
        $data = $request->validate([
            'proyek_id' => ['required', 'exists:proyeks,id'],
            'judul' => ['required', 'string'],
            'kategori' => ['nullable', 'string'],
            'tanggal' => ['nullable', 'date'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        if (auth()->user()->isAdmin()) abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($data['proyek_id'])->exists(), 403);

        $dir = public_path('storage/dokumentasi');
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $name = Str::random(40) . '.' . $request->file('file')->extension();
        $request->file('file')->move($dir, $name);
        $data['file_path'] = 'dokumentasi/' . $name;
        $data['uploaded_by'] = auth()->id();
        unset($data['file']);

        Dokumentasi::create($data);

        return back()->with('success', 'Dokumentasi berhasil diunggah.');
    }

    public function edit(Dokumentasi $dokumentasi)
    {
        $this->authorize('manage-dokumentasi');

        if (auth()->user()->isAdmin()) {
            abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($dokumentasi->proyek_id)->exists(), 403);
        }

        $proyeks = auth()->user()->isAdmin()
            ? auth()->user()->proyekSebagaiAdmin()->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();

        return view('dokumentasi.edit', compact('dokumentasi', 'proyeks'));
    }

    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        $this->authorize('manage-dokumentasi');

        if (auth()->user()->isAdmin()) {
            abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($dokumentasi->proyek_id)->exists(), 403);
        }

        $data = $request->validate([
            'proyek_id' => ['required', 'exists:proyeks,id'],
            'judul'     => ['required', 'string'],
            'kategori'  => ['nullable', 'string'],
            'tanggal'   => ['nullable', 'date'],
            'file'      => ['nullable', 'file', 'max:10240'],
        ]);

        if (auth()->user()->isAdmin()) {
            abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($data['proyek_id'])->exists(), 403);
        }

        // Ganti file jika ada upload baru
        if ($request->hasFile('file')) {
            // Hapus file lama
            $oldPath = public_path('storage/' . $dokumentasi->file_path);
            if (file_exists($oldPath)) @unlink($oldPath);

            $dir = public_path('storage/dokumentasi');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = Str::random(40) . '.' . $request->file('file')->extension();
            $request->file('file')->move($dir, $name);
            $data['file_path'] = 'dokumentasi/' . $name;
        }
        unset($data['file']);

        $dokumentasi->update($data);

        return redirect()->route('dokumentasi.index')->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi)
    {
        $this->authorize('manage-dokumentasi');

        if (auth()->user()->isAdmin()) {
            abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($dokumentasi->proyek_id)->exists(), 403);
        }

        // Hapus file fisik
        $filePath = public_path('storage/' . $dokumentasi->file_path);
        if (file_exists($filePath)) @unlink($filePath);

        $dokumentasi->delete();

        return back()->with('success', 'Dokumentasi berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $dokumens = Dokumentasi::with('proyek')
            ->when(auth()->user()->isAdmin(), fn ($q) => $q->whereIn('proyek_id', auth()->user()->proyekSebagaiAdmin()->pluck('proyeks.id')))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->when($request->kategori, fn ($q) => $q->where('kategori', $request->kategori))
            ->latest('tanggal')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Dokumentasi');

        $headers = ['A' => 'No', 'B' => 'Judul', 'C' => 'Kategori', 'D' => 'Proyek', 'E' => 'Tanggal', 'F' => 'Tipe File'];
        foreach ($headers as $col => $h) {
            $sheet->setCellValue("{$col}1", $h);
        }
        $sheet->getStyle('A1:F1')->applyFromArray([
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1a1a1a']],
            'font' => ['color' => ['argb' => 'FFFFFFFF'], 'bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);

        $row = 2;
        foreach ($dokumens as $i => $d) {
            $ext = strtoupper(pathinfo($d->file_path ?? '', PATHINFO_EXTENSION));
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $d->judul);
            $sheet->setCellValue("C{$row}", $d->kategori ?? '-');
            $sheet->setCellValue("D{$row}", $d->proyek->nama ?? '-');
            $sheet->setCellValue("E{$row}", $d->tanggal ? $d->tanggal->format('d/m/Y') : '-');
            $sheet->setCellValue("F{$row}", $ext ?: '-');
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            ]);
            $row++;
        }

        foreach (['A','B','C','D','E','F'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new XlsxWriter($spreadsheet);
        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            'dokumentasi-' . now()->format('Ymd') . '.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function exportPdf(Request $request)
    {
        $dokumens = Dokumentasi::with('proyek')
            ->when(auth()->user()->isAdmin(), fn ($q) => $q->whereIn('proyek_id', auth()->user()->proyekSebagaiAdmin()->pluck('proyeks.id')))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->when($request->kategori, fn ($q) => $q->where('kategori', $request->kategori))
            ->latest('tanggal')->get();

        return Pdf::loadView('dokumentasi.export-pdf', compact('dokumens'))
            ->setPaper('a4', 'portrait')
            ->download('dokumentasi-' . now()->format('Ymd') . '.pdf');
    }
}
