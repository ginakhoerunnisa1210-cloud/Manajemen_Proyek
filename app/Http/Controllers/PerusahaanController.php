<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class PerusahaanController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-perusahaan');

        $perusahaans = Perusahaan::when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('perusahaan.index', compact('perusahaans'));
    }

    public function create()
    {
        $this->authorize('manage-perusahaan');
        return view('perusahaan.create');
    }

    public function store(Request $request)
    {
        $this->authorize('manage-perusahaan');
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:perusahaan,partner'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'string', 'max:255'],
            'pic' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);
        if ($request->hasFile('logo')) {
            $dir = public_path('storage/logo'); if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = Str::random(40).'.'.$request->file('logo')->extension();
            $request->file('logo')->move($dir, $name); $data['logo_path']='logo/'.$name;
        }
        unset($data['logo']);
        $data['created_by'] = auth()->id();

        Perusahaan::create($data);

        return redirect()->route('perusahaan.index')->with('success', 'Perusahaan/partner berhasil ditambahkan.');
    }

    public function show(Perusahaan $perusahaan)
    {
        $this->authorize('view-perusahaan');
        $perusahaan->load(['proyeks' => fn ($q) => $q->latest()->take(10)]);
        return view('perusahaan.show', compact('perusahaan'));
    }

    public function edit(Perusahaan $perusahaan)
    {
        $this->authorize('manage-perusahaan');
        return view('perusahaan.edit', compact('perusahaan'));
    }

    public function update(Request $request, Perusahaan $perusahaan)
    {
        $this->authorize('manage-perusahaan');
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'in:perusahaan,partner'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'alamat' => ['nullable', 'string'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'npwp' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'string', 'max:255'],
            'pic' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('logo')) {
            $dir = public_path('storage/logo'); if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = Str::random(40).'.'.$request->file('logo')->extension();
            $request->file('logo')->move($dir, $name); $data['logo_path']='logo/'.$name;
        }
        unset($data['logo']);
        $perusahaan->update($data);

        return redirect()->route('perusahaan.index')->with('success', 'Perusahaan/partner berhasil diperbarui.');
    }

    public function destroy(Perusahaan $perusahaan)
    {
        $this->authorize('manage-perusahaan');
        $perusahaan->delete();

        return redirect()->route('perusahaan.index')->with('success', 'Perusahaan/partner berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $this->authorize('view-perusahaan');

        $perusahaans = Perusahaan::when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->orderBy('nama')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Perusahaan');

        $headers = ['A' => 'No', 'B' => 'Nama', 'C' => 'Jenis', 'D' => 'PIC',
                    'E' => 'Telepon', 'F' => 'Email', 'G' => 'NPWP', 'H' => 'Website', 'I' => 'Jumlah Proyek'];
        foreach ($headers as $col => $h) {
            $sheet->setCellValue("{$col}1", $h);
        }
        $sheet->getStyle('A1:I1')->applyFromArray([
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1a1a1a']],
            'font' => ['color' => ['argb' => 'FFFFFFFF'], 'bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);

        $row = 2;
        foreach ($perusahaans as $i => $p) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $p->nama);
            $sheet->setCellValue("C{$row}", $p->jenis === 'perusahaan' ? 'Perusahaan' : 'Partner');
            $sheet->setCellValue("D{$row}", $p->pic ?? '-');
            $sheet->setCellValue("E{$row}", $p->telepon ?? '-');
            $sheet->setCellValue("F{$row}", $p->email ?? '-');
            $sheet->setCellValue("G{$row}", $p->npwp ?? '-');
            $sheet->setCellValue("H{$row}", $p->website ?? '-');
            $sheet->setCellValue("I{$row}", $p->proyeks()->count());
            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            ]);
            $row++;
        }

        foreach (['A','B','C','D','E','F','G','H','I'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new XlsxWriter($spreadsheet);
        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            'perusahaan-partner-' . now()->format('Ymd') . '.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('view-perusahaan');

        $perusahaans = Perusahaan::when($request->search, fn ($q) => $q->where('nama', 'like', "%{$request->search}%"))
            ->orderBy('nama')->get();

        return Pdf::loadView('perusahaan.export-pdf', compact('perusahaans'))
            ->setPaper('a4', 'landscape')
            ->download('perusahaan-partner-' . now()->format('Ymd') . '.pdf');
    }
}
