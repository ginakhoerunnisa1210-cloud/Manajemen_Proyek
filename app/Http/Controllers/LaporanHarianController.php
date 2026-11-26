<?php

namespace App\Http\Controllers;

use App\Models\LaporanHarian;
use App\Http\Controllers\Concerns\ExcelKopSurat;
use App\Models\Proyek;
use App\Models\Barang;
use App\Models\PengaturanPerusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanHarianController extends Controller
{
    use ExcelKopSurat;
    public function index(Request $request)
    {
        $this->authorize('access-laporan');

        $user = auth()->user();
        $projectIds = $user->isAdmin() ? $user->proyekSebagaiAdmin()->pluck('proyeks.id') : null;

        $laporans = LaporanHarian::with('proyek')
            ->when($projectIds !== null, fn ($q) => $q->whereIn('proyek_id', $projectIds))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->latest('tanggal')
            ->paginate(10);

        $proyeks = $projectIds !== null
            ? Proyek::whereIn('id', $projectIds)->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();
        return view('laporan.index', compact('laporans', 'proyeks'));
    }

    public function export(Request $request)
    {
        $this->authorize('access-laporan');

        $user = auth()->user();
        $projectIds = $user->isAdmin() ? $user->proyekSebagaiAdmin()->pluck('proyeks.id') : null;

        $laporans = LaporanHarian::with(['proyek', 'pembuat'])
            ->when($projectIds !== null, fn ($q) => $q->whereIn('proyek_id', $projectIds))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->latest('tanggal')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Harian');

        // Kop surat
        $partner = $request->proyek_id ? \App\Models\Proyek::find($request->proyek_id)?->perusahaan : null;
        $row = $this->tulisKopSurat($sheet, 'J', $partner);

        // Judul
        $sheet->mergeCells("A{$row}:J{$row}");
        $sheet->setCellValue("A{$row}", 'LAPORAN HARIAN PEKERJAAN');
        $sheet->getStyle("A{$row}")->applyFromArray(['font' => ['bold' => true, 'size' => 13], 'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]]);
        $row += 2;

        $headers = ['A' => 'No', 'B' => 'No. Laporan', 'C' => 'Nama Proyek', 'D' => 'Tanggal',
                    'E' => 'Dibuat Oleh', 'F' => 'Cuaca', 'G' => 'Jml Pekerja',
                    'H' => 'Progress', 'I' => 'Kendala', 'J' => 'Status'];

        foreach ($headers as $col => $label) {
            $sheet->setCellValue("{$col}{$row}", $label);
            $sheet->getStyle("{$col}{$row}")->getFont()->setBold(true);
            $sheet->getStyle("{$col}{$row}")->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF1E293B');
            $sheet->getStyle("{$col}{$row}")->getFont()->getColor()->setARGB('FFFFFFFF');
        }
        $row++;

        foreach ($laporans as $i => $lap) {
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", 'LH-' . $lap->id);
            $sheet->setCellValue("C{$row}", $lap->proyek->nama ?? '-');
            $sheet->setCellValue("D{$row}", $lap->tanggal->format('d/m/Y'));
            $sheet->setCellValue("E{$row}", $lap->pembuat->name ?? '-');
            $sheet->setCellValue("F{$row}", $lap->cuaca ?? '-');
            $sheet->setCellValue("G{$row}", $lap->jumlah_tenaga_kerja ?? 0);
            $sheet->setCellValue("H{$row}", $lap->progress_hari_ini ?? '-');
            $sheet->setCellValue("I{$row}", $lap->kendala ?? '-');
            $sheet->setCellValue("J{$row}", $lap->status === 'submitted' ? 'Terkirim' : 'Draft');
            $row++;
        }

        foreach (array_keys($headers) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'laporan-harian-' . now()->format('Y-m-d') . '.xlsx';
        $writer = new XlsxWriter($spreadsheet);

        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('access-laporan');

        $user = auth()->user();
        $projectIds = $user->isAdmin() ? $user->proyekSebagaiAdmin()->pluck('proyeks.id') : null;

        $laporans = LaporanHarian::with(['proyek', 'pembuat'])
            ->when($projectIds !== null, fn ($q) => $q->whereIn('proyek_id', $projectIds))
            ->when($request->proyek_id, fn ($q) => $q->where('proyek_id', $request->proyek_id))
            ->latest('tanggal')
            ->get();

        $partner = $request->proyek_id ? Proyek::find($request->proyek_id)?->perusahaan : null;

        return Pdf::loadView('laporan.pdf-list', compact('laporans', 'partner'))
            ->setPaper('a4', 'portrait')
            ->download('laporan-harian-' . now()->format('Y-m-d') . '.pdf');
    }

    public function create()
    {
        $user = auth()->user();
        $projectIds = $user->isAdmin() ? $user->proyekSebagaiAdmin()->pluck('proyeks.id') : null;
        $proyeks = $projectIds !== null
            ? Proyek::whereIn('id', $projectIds)->orderBy('nama')->get()
            : Proyek::orderBy('nama')->get();
        $barangs = Barang::orderBy('nama')->get(['id', 'nama', 'satuan']);
        return view('laporan.create', compact('proyeks', 'barangs'));
    }

    public function store(Request $request)
    {
        $this->authorize('manage-laporan');
        $data = $request->validate([
            'proyek_id' => ['required', 'exists:proyeks,id'],
            'tanggal' => ['required', 'date'],
            'cuaca' => ['nullable', 'string'],
            'jumlah_tenaga_kerja' => ['nullable', 'integer'],
            'tenaga_kerja' => ['nullable', 'array'],
            'tenaga_kerja.*.jabatan' => ['nullable', 'string', 'max:100'],
            'tenaga_kerja.*.jumlah' => ['nullable', 'integer', 'min:0'],
            'bahan' => ['nullable', 'array'],
            'bahan.*.nama' => ['nullable', 'string', 'max:150'],
            'bahan.*.status' => ['nullable', 'in:Diterima,Ditolak,Tidak Ada'],
            'bahan.*.satuan' => ['nullable', 'string', 'max:40'],
            'peralatan' => ['nullable', 'array'],
            'peralatan.*.nama' => ['nullable', 'string', 'max:150'],
            'peralatan.*.jumlah' => ['nullable', 'integer', 'min:0'],
            'pekerjaan' => ['nullable', 'array'],
            'pekerjaan.*.uraian' => ['nullable', 'string', 'max:500'],
            'pekerjaan.*.hasil' => ['nullable', 'string', 'max:500'],
            'pekerjaan.*.foto' => ['nullable', 'array'],
            'pekerjaan.*.foto.*' => ['nullable', 'image', 'max:5120'],
            'progress_hari_ini' => ['nullable', 'string'],
            'kendala' => ['nullable', 'string'],
            'pekerjaan_diperiksa' => ['nullable', 'string'],
            'instruksi' => ['nullable', 'string'],
            'catatan' => ['nullable', 'string'],
            'diperiksa_oleh' => ['nullable', 'string', 'max:150'],
            'foto.*' => ['nullable', 'image', 'max:5120'],
            'ttd_dibuat' => ['nullable', 'image', 'max:2048'],
            'ttd_diperiksa' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['tenaga_kerja'] = array_values(array_filter($data['tenaga_kerja'] ?? [], fn ($row) => !empty($row['jabatan'])));
        $data['bahan'] = array_values(array_filter($data['bahan'] ?? [], fn ($row) => !empty($row['nama'])));
        $data['peralatan'] = array_values(array_filter($data['peralatan'] ?? [], fn ($row) => !empty($row['nama'])));
        $data['pekerjaan'] = array_values(array_filter($data['pekerjaan'] ?? [], fn ($row) => !empty($row['uraian'])));
        $data['pekerjaan'] = $this->storeWorkPhotos($data['pekerjaan'], $request);
        $data['jumlah_tenaga_kerja'] = collect($data['tenaga_kerja'])
            ->sum(fn ($row) => (int) ($row['jumlah'] ?? 0));

        $fotoPaths = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $dir = public_path('storage/laporan-harian'); if (!is_dir($dir)) mkdir($dir, 0755, true); $name = Str::random(40).'.'.$file->extension(); $file->move($dir, $name); $fotoPaths[] = 'laporan-harian/'.$name;
            }
        }

        $data['foto'] = $fotoPaths;
        $data['dibuat_oleh'] = auth()->id();
        $data['status'] = 'submitted';

        // Simpan foto tanda tangan
        foreach (['ttd_dibuat', 'ttd_diperiksa'] as $field) {
            if ($request->hasFile($field)) {
                $dir = public_path('storage/laporan-ttd');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $name = Str::random(40) . '.' . $request->file($field)->extension();
                $request->file($field)->move($dir, $name);
                $data[$field . '_path'] = 'laporan-ttd/' . $name;
            }
        }

        $laporan = LaporanHarian::create($data);

        // Auto-simpan foto laporan ke tabel dokumentasis
        $this->simpanFotoKeDokumentasi($laporan, $fotoPaths, $data['pekerjaan'] ?? []);

        return redirect()->route('laporan.show', $laporan)->with('success', 'Laporan harian berhasil disimpan.');
    }

    public function show(LaporanHarian $laporan)
    {
        $this->authorize('access-laporan');
        $laporan->load(['proyek.perusahaan', 'pembuat']);
        $kop = $laporan->proyek->perusahaan ?? \App\Models\Perusahaan::where('jenis', 'perusahaan')->first();
        $logoPath = $kop?->logo_path ?: PengaturanPerusahaan::current()->logo_path;
        $logoData = $this->logoData($logoPath);
        return view('laporan.show', compact('laporan', 'kop', 'logoPath', 'logoData'));
    }

    public function pdf(LaporanHarian $laporan)
    {
        $this->authorize('access-laporan');
        $laporan->load(['proyek.perusahaan', 'pembuat']);
        $kop = $laporan->proyek->perusahaan ?? \App\Models\Perusahaan::where('jenis', 'perusahaan')->first();
        $logoPath = $kop?->logo_path ?: PengaturanPerusahaan::current()->logo_path;
        $logoData = $this->logoData($logoPath);

        return Pdf::loadView('laporan.pdf', compact('laporan', 'kop', 'logoData'))
            ->setPaper('a4', 'portrait')
            ->download('laporan-harian-' . $laporan->id . '.pdf');
    }

    private function logoData(?string $logoPath): ?string
    {
        if (!$logoPath) {
            return null;
        }

        $relativePath = ltrim(str_replace('storage/', '', $logoPath), '/');
        $logoFile = public_path('storage/' . $relativePath);
        if (!is_file($logoFile)) {
            $logoFile = storage_path('app/public/' . $relativePath);
        }

        return is_file($logoFile)
            ? 'data:' . (mime_content_type($logoFile) ?: 'image/png') . ';base64,' . base64_encode(file_get_contents($logoFile))
            : null;
    }

    public function edit(LaporanHarian $laporan)
    {
        $this->authorize('manage-laporan');
        $proyeks = Proyek::orderBy('nama')->get();
        $barangs = \App\Models\Barang::orderBy('nama')->get(['id', 'nama', 'satuan']);
        return view('laporan.edit', compact('laporan', 'proyeks', 'barangs'));
    }

    public function update(Request $request, LaporanHarian $laporan)
    {
        $this->authorize('manage-laporan');
        $data = $request->validate([
            'proyek_id'             => ['required', 'exists:proyeks,id'],
            'tanggal'               => ['required', 'date'],
            'cuaca'                 => ['nullable', 'string'],
            'jumlah_tenaga_kerja'   => ['nullable', 'integer'],
            'tenaga_kerja'          => ['nullable', 'array'],
            'tenaga_kerja.*.jabatan'=> ['nullable', 'string', 'max:100'],
            'tenaga_kerja.*.jumlah' => ['nullable', 'integer', 'min:0'],
            'bahan'                 => ['nullable', 'array'],
            'bahan.*.nama'          => ['nullable', 'string', 'max:150'],
            'bahan.*.status'        => ['nullable', 'in:Diterima,Ditolak,Tidak Ada'],
            'bahan.*.satuan'        => ['nullable', 'string', 'max:40'],
            'peralatan'             => ['nullable', 'array'],
            'peralatan.*.nama'      => ['nullable', 'string', 'max:150'],
            'peralatan.*.jumlah'    => ['nullable', 'integer', 'min:0'],
            'pekerjaan'             => ['nullable', 'array'],
            'pekerjaan.*.uraian'    => ['nullable', 'string', 'max:500'],
            'pekerjaan.*.hasil'     => ['nullable', 'string', 'max:500'],
            'pekerjaan.*.foto'      => ['nullable', 'array'],
            'pekerjaan.*.foto.*'    => ['nullable', 'image', 'max:5120'],
            'progress_hari_ini'     => ['nullable', 'string'],
            'kendala'               => ['nullable', 'string'],
            'pekerjaan_diperiksa'   => ['nullable', 'string'],
            'instruksi'             => ['nullable', 'string'],
            'catatan'               => ['nullable', 'string'],
            'diperiksa_oleh'        => ['nullable', 'string', 'max:150'],
            'foto.*'                => ['nullable', 'image', 'max:5120'],
            'ttd_dibuat'            => ['nullable', 'image', 'max:2048'],
            'ttd_diperiksa'         => ['nullable', 'image', 'max:2048'],
        ]);

        // Filter baris kosong
        $data['tenaga_kerja'] = array_values(array_filter($data['tenaga_kerja'] ?? [], fn ($row) => !empty($row['jabatan'])));
        $data['bahan']        = array_values(array_filter($data['bahan'] ?? [], fn ($row) => !empty($row['nama'])));
        $data['peralatan']    = array_values(array_filter($data['peralatan'] ?? [], fn ($row) => !empty($row['nama'])));
        $data['pekerjaan']    = array_values(array_filter($data['pekerjaan'] ?? [], fn ($row) => !empty($row['uraian'])));
        $data['pekerjaan']    = $this->storeWorkPhotos($data['pekerjaan'], $request);
        $data['jumlah_tenaga_kerja'] = collect($data['tenaga_kerja'])->sum(fn ($row) => (int) ($row['jumlah'] ?? 0))
            ?: ($data['jumlah_tenaga_kerja'] ?? $laporan->jumlah_tenaga_kerja);

        // Foto utama: tambahkan ke yang sudah ada
        $newFotoPaths = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $dir = public_path('storage/laporan-harian');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $name = Str::random(40) . '.' . $file->extension();
                $file->move($dir, $name);
                $newFotoPaths[] = 'laporan-harian/' . $name;
            }
            $data['foto'] = array_merge($laporan->foto ?? [], $newFotoPaths);
        }

        // Hapus foto tertentu jika diminta
        if ($request->has('hapus_foto')) {
            $hapusFotoIdx = $request->input('hapus_foto', []);
            $existingFoto = $laporan->foto ?? [];
            foreach ($hapusFotoIdx as $idx) {
                if (isset($existingFoto[$idx])) {
                    @unlink(public_path('storage/' . $existingFoto[$idx]));
                    unset($existingFoto[$idx]);
                }
            }
            $data['foto'] = array_values($existingFoto);
            // Gabungkan dengan foto baru jika ada
            if (!empty($newFotoPaths)) {
                $data['foto'] = array_merge($data['foto'], $newFotoPaths);
            }
        }

        // TTD
        foreach (['ttd_dibuat', 'ttd_diperiksa'] as $field) {
            if ($request->hasFile($field)) {
                $dir = public_path('storage/laporan-ttd');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $name = Str::random(40) . '.' . $request->file($field)->extension();
                $request->file($field)->move($dir, $name);
                $data[$field . '_path'] = 'laporan-ttd/' . $name;
            }
        }

        $laporan->update($data);

        // Sync foto baru ke dokumentasi (hanya foto yang baru diupload saat update)
        $newPekerjaanFotos = collect($data['pekerjaan'])->flatMap(fn ($p) => $p['foto'] ?? [])->all();
        $allNewFotos = array_merge($newFotoPaths, $newPekerjaanFotos);
        if (!empty($allNewFotos)) {
            $this->simpanFotoKeDokumentasi($laporan, $newFotoPaths, $data['pekerjaan']);
        }

        return redirect()->route('laporan.show', $laporan)->with('success', 'Laporan harian berhasil diperbarui.');
    }

    public function destroy(LaporanHarian $laporan)
    {
        $this->authorize('manage-laporan');
        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan harian berhasil dihapus.');
    }

    private function storeWorkPhotos(array $works, Request $request): array
    {
        foreach ($works as $index => &$work) {
            $paths = [];
            foreach ($request->file("pekerjaan.$index.foto", []) as $file) {
                $dir = public_path('storage/laporan-harian');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $name = Str::random(40) . '.' . $file->extension();
                $file->move($dir, $name);
                $paths[] = 'laporan-harian/' . $name;
            }
            $work['foto'] = $paths;
        }

        return $works;
    }

    /**
     * Auto-simpan foto dari laporan harian ke tabel dokumentasis
     * sehingga foto langsung muncul di halaman Dokumentasi per proyek.
     *
     * @param LaporanHarian $laporan
     * @param array $fotoPaths  foto utama laporan (top-level)
     * @param array $pekerjaan  array item pekerjaan (masing-masing bisa punya foto)
     */
    private function simpanFotoKeDokumentasi(LaporanHarian $laporan, array $fotoPaths, array $pekerjaan): void
    {
        $allPaths = $fotoPaths;

        // Kumpulkan foto dari masing-masing pekerjaan
        foreach ($pekerjaan as $item) {
            if (!empty($item['foto']) && is_array($item['foto'])) {
                $allPaths = array_merge($allPaths, $item['foto']);
            }
        }

        if (empty($allPaths)) return;

        $tanggalLabel = $laporan->tanggal instanceof \Carbon\Carbon
            ? $laporan->tanggal->format('d/m/Y')
            : \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y');

        foreach ($allPaths as $index => $path) {
            if (empty($path)) continue;
            \App\Models\Dokumentasi::create([
                'proyek_id'   => $laporan->proyek_id,
                'judul'       => 'Laporan Harian ' . $tanggalLabel
                                 . ($index > 0 ? ' (' . ($index + 1) . ')' : ''),
                'kategori'    => 'laporan_harian',
                'file_path'   => $path,
                'tanggal'     => $laporan->tanggal,
                'uploaded_by' => $laporan->dibuat_oleh,
            ]);
        }
    }
}
