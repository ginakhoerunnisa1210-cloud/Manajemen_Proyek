<?php

namespace App\Http\Controllers;

use App\Models\FaceDescriptor;
use App\Models\Pekerja;
use App\Models\Proyek;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class PekerjaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage-pekerja');

        $pekerjas = $this->scopedQuery()->with('proyek')
            ->when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $proyeks = $this->availableProjects();

        return view('pekerja.index', compact('pekerjas', 'proyeks'));
    }

    public function create()
    {
        $this->authorize('manage-pekerja');
        $proyeks = $this->availableProjects();
        return view('pekerja.create', compact('proyeks'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-pekerja');
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'peran' => ['nullable', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:50'],
            'proyek_id' => ['nullable', 'exists:proyeks,id'],
        ]);
        $this->assertProjectAccess($data['proyek_id'] ?? null);

        $pekerja = Pekerja::create($data);

        return redirect()->route('pekerja.registerFace', $pekerja)
            ->with('success', 'Pekerja berhasil ditambahkan. Silakan daftarkan wajahnya agar bisa dipakai untuk absensi otomatis.');
    }

    public function edit(Pekerja $pekerja)
    {
        $this->authorize('manage-pekerja');
        $this->assertProjectAccess($pekerja->proyek_id);
        $proyeks = $this->availableProjects();
        return view('pekerja.edit', compact('pekerja', 'proyeks'));
    }

    public function update(Request $request, Pekerja $pekerja)
    {
        $this->authorize('manage-pekerja');
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'peran' => ['nullable', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:50'],
            'proyek_id' => ['nullable', 'exists:proyeks,id'],
            'aktif' => ['nullable', 'boolean'],
            'tarif_harian' => ['nullable', 'integer', 'min:0'],
        ]);
        $this->assertProjectAccess($pekerja->proyek_id);
        $this->assertProjectAccess($data['proyek_id'] ?? null);
        $data['aktif'] = $request->boolean('aktif');

        $pekerja->update($data);

        return redirect()->route('pekerja.index')->with('success', 'Data pekerja berhasil diperbarui.');
    }

    public function destroy(Pekerja $pekerja)
    {
        $this->authorize('manage-pekerja');
        $this->assertProjectAccess($pekerja->proyek_id);
        $pekerja->delete();
        return redirect()->route('pekerja.index')->with('success', 'Data pekerja berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $this->authorize('manage-pekerja');

        $pekerjas = $this->scopedQuery()->with('proyek')
            ->when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->orderBy('nama')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Pekerja');

        $headers = ['A' => 'No', 'B' => 'Nama', 'C' => 'Peran', 'D' => 'Proyek',
                    'E' => 'No. Telepon', 'F' => 'Tarif Harian', 'G' => 'Status', 'H' => 'Wajah'];
        foreach ($headers as $col => $h) {
            $sheet->setCellValue("{$col}1", $h);
        }
        $sheet->getStyle('A1:H1')->applyFromArray([
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1a1a1a']],
            'font' => ['color' => ['argb' => 'FFFFFFFF'], 'bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);

        $row = 2;
        foreach ($pekerjas as $i => $p) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $p->nama);
            $sheet->setCellValue("C{$row}", $p->peran ?? '-');
            $sheet->setCellValue("D{$row}", $p->proyek->nama ?? '-');
            $sheet->setCellValue("E{$row}", $p->no_telepon ?? '-');
            $sheet->setCellValue("F{$row}", $p->tarif_harian ?? 0);
            $sheet->setCellValue("G{$row}", $p->aktif ? 'Aktif' : 'Nonaktif');
            $sheet->setCellValue("H{$row}", $p->wajah_terdaftar ? 'Terdaftar' : 'Belum');
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            ]);
            $row++;
        }

        foreach (['A','B','C','D','E','F','G','H'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new XlsxWriter($spreadsheet);
        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            'data-pekerja-' . now()->format('Ymd') . '.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('manage-pekerja');

        $pekerjas = $this->scopedQuery()->with('proyek')
            ->when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->orderBy('nama')->get();

        return Pdf::loadView('pekerja.export-pdf', compact('pekerjas'))
            ->setPaper('a4', 'portrait')
            ->download('data-pekerja-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * Tampilkan halaman kamera untuk mendaftarkan wajah pekerja (Tahap 6).
     */
    public function registerFace(Pekerja $pekerja)
    {
        $this->authorize('manage-pekerja');
        $this->assertProjectAccess($pekerja->proyek_id);
        return view('pekerja.register-face', compact('pekerja'));
    }

    /**
     * Terima face descriptor (128 angka float) yang dihasilkan face-api.js di browser
     * setelah mendeteksi wajah pekerja, lalu simpan ke tabel face_descriptors.
     */
    public function storeFaceDescriptor(Request $request, Pekerja $pekerja)
    {
        $this->authorize('manage-pekerja');
        $this->assertProjectAccess($pekerja->proyek_id);

        $data = $request->validate([
            'descriptor' => ['required', 'array', 'size:128'],
            'descriptor.*' => ['numeric'],
        ]);

        FaceDescriptor::create([
            'pekerja_id' => $pekerja->id,
            'descriptor' => $data['descriptor'],
        ]);

        $pekerja->update(['wajah_terdaftar' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Wajah ' . $pekerja->nama . ' berhasil didaftarkan.',
        ]);
    }

    private function scopedQuery()
    {
        if (!auth()->user()->isAdmin()) {
            return Pekerja::query();
        }

        $projectIds = auth()->user()->proyekSebagaiAdmin()->pluck('proyeks.id');

        return Pekerja::where(function ($query) use ($projectIds) {
            $query->whereNull('proyek_id')->orWhereIn('proyek_id', $projectIds);
        });
    }

    private function availableProjects()
    {
        return auth()->user()->isAdmin()
            ? auth()->user()->proyekSebagaiAdmin()->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();
    }

    private function assertProjectAccess(?int $projectId): void
    {
        if (auth()->user()->isAdmin() && $projectId !== null) {
            abort_unless(auth()->user()->proyekSebagaiAdmin()->whereKey($projectId)->exists(), 403);
        }
    }
}
