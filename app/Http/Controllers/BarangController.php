<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMutasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('access-barang');

        $tab      = in_array($request->tab, ['masuk', 'keluar']) ? $request->tab : 'list';
        $proyekId = $request->proyek_id ?: null;

        // Query dasar barang
        $barangQuery = Barang::query()
            ->when($request->search, fn ($q) => $q
                ->where('nama', 'like', "%{$request->search}%")
                ->orWhere('kategori', 'like', "%{$request->search}%")
            );

        // Jika filter proyek aktif: hanya tampilkan barang yang pernah dimutasi di proyek itu
        if ($proyekId) {
            $barangQuery->whereHas('mutasis', fn ($q) => $q->where('proyek_id', $proyekId));
        }

        $barangs = $barangQuery->orderBy('nama')->paginate(15)->withQueryString();

        // Jika filter proyek aktif: hitung stok net per proyek untuk setiap barang
        $stokPerProyek = [];
        if ($proyekId) {
            $ids = $barangs->getCollection()->pluck('id');
            $rows = BarangMutasi::selectRaw(
                    'barang_id,
                     SUM(CASE WHEN jenis = "masuk" THEN jumlah ELSE -jumlah END) as stok_proyek'
                )
                ->whereIn('barang_id', $ids)
                ->where('proyek_id', $proyekId)
                ->groupBy('barang_id')
                ->get();
            foreach ($rows as $r) {
                $stokPerProyek[$r->barang_id] = max(0, $r->stok_proyek);
            }
        }

        // Riwayat mutasi (masuk/keluar) — dipakai saat tab 'masuk' atau 'keluar' dipilih.
        $mutasis = BarangMutasi::with('barang', 'proyek')
            ->when($tab !== 'list', fn ($q) => $q->where('jenis', $tab))
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->when($request->search, fn ($q) => $q->whereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$request->search}%")))
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        $tujuhHariLalu = now()->subDays(7);

        // Summary cards — ikut filter proyek jika aktif
        $totalBarang     = $proyekId
            ? Barang::whereHas('mutasis', fn ($q) => $q->where('proyek_id', $proyekId))->count()
            : Barang::count();
        $stokRendahCount = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();
        $barangStokRendah = Barang::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->take(6)->get();
        $masukSeminggu   = BarangMutasi::where('jenis', 'masuk')
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->where('tanggal', '>=', $tujuhHariLalu)->sum('jumlah');
        $keluarSeminggu  = BarangMutasi::where('jenis', 'keluar')
            ->when($proyekId, fn ($q) => $q->where('proyek_id', $proyekId))
            ->where('tanggal', '>=', $tujuhHariLalu)->sum('jumlah');

        $proyeks = \App\Models\Proyek::orderBy('nama')->get();

        return view('barang.index', compact(
            'barangs', 'stokPerProyek', 'totalBarang', 'stokRendahCount', 'barangStokRendah',
            'masukSeminggu', 'keluarSeminggu', 'tab', 'mutasis', 'proyeks', 'proyekId'
        ));
    }

    public function scanNota()
    {
        $this->authorize('manage-barang');
        $barangs = Barang::orderBy('nama')->get();
        $proyeks = \App\Models\Proyek::orderBy('nama')->get();
        return view('barang.scan-nota', compact('barangs', 'proyeks'));
    }

    public function storeScanNota(Request $request)
    {
        $this->authorize('manage-barang');
        $request->validate([
            'items'             => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'exists:barangs,id'],
            'items.*.jumlah'    => ['required', 'numeric', 'min:0.01'],
            'items.*.jenis'     => ['required', 'in:masuk,keluar'],
            'tanggal'           => ['required', 'date'],
            'proyek_id'         => ['nullable', 'exists:proyeks,id'],
            'keterangan'        => ['nullable', 'string'],
            'foto_nota'         => ['nullable', 'image', 'max:5120'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_nota')) {
            $dir = public_path('storage/barang-nota');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = \Illuminate\Support\Str::random(40) . '.' . $request->file('foto_nota')->extension();
            $request->file('foto_nota')->move($dir, $name);
            $fotoPath = 'barang-nota/' . $name;
        }

        foreach ($request->items as $item) {
            $barang = Barang::findOrFail($item['barang_id']);
            BarangMutasi::create([
                'barang_id'   => $barang->id,
                'proyek_id'   => $request->proyek_id,
                'jenis'       => $item['jenis'],
                'jumlah'      => $item['jumlah'],
                'tanggal'     => $request->tanggal,
                'keterangan'  => $request->keterangan . ($fotoPath ? ' [nota: ' . $fotoPath . ']' : ''),
                'created_by'  => auth()->id(),
            ]);

            $barang->stok = $item['jenis'] === 'masuk'
                ? $barang->stok + $item['jumlah']
                : max(0, $barang->stok - $item['jumlah']);
            $barang->save();
        }

        return redirect()->route('barang.index', ['tab' => 'masuk'])
            ->with('success', count($request->items) . ' item berhasil dicatat dari nota.');
    }

    /**
     * Mutasi cepat dari form inline di tab masuk/keluar.
     * Jika barang belum ada (barang_id kosong), buat dulu otomatis.
     */
    public function mutasiCepat(Request $request)
    {
        $this->authorize('manage-barang');

        $data = $request->validate([
            'nama'       => ['required', 'string', 'max:255'],
            'barang_id'  => ['nullable', 'exists:barangs,id'],
            'jenis'      => ['required', 'in:masuk,keluar'],
            'jumlah'     => ['required', 'numeric', 'min:0.01'],
            'proyek_id'  => ['nullable', 'exists:proyeks,id'],
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        // Cari barang berdasarkan id (jika ada) atau nama (case-insensitive)
        if (!empty($data['barang_id'])) {
            $barang = Barang::findOrFail($data['barang_id']);
        } else {
            $barang = Barang::whereRaw('LOWER(nama) = ?', [strtolower($data['nama'])])->first();
            if (!$barang) {
                $barang = Barang::create([
                    'nama'   => $data['nama'],
                    'satuan' => 'pcs',
                    'stok'   => 0,
                ]);
            }
        }

        BarangMutasi::create([
            'barang_id'  => $barang->id,
            'proyek_id'  => $data['proyek_id'] ?? null,
            'jenis'      => $data['jenis'],
            'jumlah'     => $data['jumlah'],
            'tanggal'    => $data['tanggal'],
            'keterangan' => $data['keterangan'] ?? null,
            'created_by' => auth()->id(),
        ]);

        $barang->stok = $data['jenis'] === 'masuk'
            ? $barang->stok + $data['jumlah']
            : max(0, $barang->stok - $data['jumlah']);
        $barang->save();

        return redirect()->route('barang.index', array_filter([
            'tab'       => $data['jenis'],
            'proyek_id' => $data['proyek_id'] ?? null,
        ]))->with('success', 'Barang "' . $barang->nama . '" berhasil dicatat.');
    }

    public function store(Request $request)
    {
        $this->authorize('manage-barang');

        // Tambah barang baru biasa
        $data = $request->validate([
            'nama'         => ['required', 'string'],
            'kategori'     => ['nullable', 'string'],
            'satuan'       => ['required', 'string'],
            'stok'         => ['required', 'numeric'],
            'lokasi_gudang' => ['nullable', 'string'],
        ]);

        Barang::create($data);

        return back()->with('success', 'Barang berhasil ditambahkan.');
    }

    public function mutasi(Request $request, Barang $barang)
    {
        $this->authorize('manage-barang');
        $data = $request->validate([
            'proyek_id' => ['nullable', 'exists:proyeks,id'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['nullable', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);
        $data['barang_id'] = $barang->id;
        $data['created_by'] = auth()->id();

        $jumlah = (float) ($data['jumlah'] ?? 0);

        BarangMutasi::create([
            'barang_id'  => $barang->id,
            'proyek_id'  => $data['proyek_id'] ?? null,
            'jenis'      => $data['jenis'],
            'jumlah'     => $jumlah,
            'tanggal'    => $data['tanggal'],
            'keterangan' => $data['keterangan'] ?? null,
            'created_by' => auth()->id(),
        ]);

        if ($jumlah > 0) {
            $barang->stok = $data['jenis'] === 'masuk'
                ? $barang->stok + $jumlah
                : max(0, $barang->stok - $jumlah);
            $barang->save();
        }

        $tab = $data['jenis'];
        $proyekId = $data['proyek_id'] ?? null;
        return redirect()->route('barang.index', array_filter(['tab' => $tab, 'proyek_id' => $proyekId]))
            ->with('success', 'Mutasi stok berhasil dicatat.');
    }

    public function edit(Barang $barang)
    {
        $this->authorize('manage-barang');
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $this->authorize('manage-barang');
        $data = $request->validate([
            'nama' => ['required', 'string'],
            'kategori' => ['nullable', 'string'],
            'satuan' => ['required', 'string'],
            'stok' => ['required', 'numeric'],
            'stok_minimum' => ['nullable', 'numeric'],
            'lokasi_gudang' => ['nullable', 'string'],
        ]);

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $this->authorize('manage-barang');
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $this->authorize('access-barang');

        $barangs = Barang::when($request->search, fn ($q) => $q
                ->where('nama', 'like', "%{$request->search}%")
                ->orWhere('kategori', 'like', "%{$request->search}%"))
            ->orderBy('nama')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang');

        // Header
        $headers = ['A' => 'No', 'B' => 'Nama Barang', 'C' => 'Kategori', 'D' => 'Satuan',
                    'E' => 'Stok', 'F' => 'Min. Stok', 'G' => 'Lokasi Gudang', 'H' => 'Status'];
        foreach ($headers as $col => $h) {
            $sheet->setCellValue("{$col}1", $h);
            $sheet->getStyle("{$col}1")->getFont()->setBold(true);
        }
        $sheet->getStyle('A1:H1')->applyFromArray([
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1a1a1a']],
            'font' => ['color' => ['argb' => 'FFFFFFFF'], 'bold' => true],
            'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        ]);

        $row = 2;
        foreach ($barangs as $i => $b) {
            $status = $b->stok <= $b->stok_minimum ? 'STOK RENDAH' : 'AMAN';
            $sheet->setCellValue("A{$row}", $i + 1);
            $sheet->setCellValue("B{$row}", $b->nama);
            $sheet->setCellValue("C{$row}", $b->kategori ?? '-');
            $sheet->setCellValue("D{$row}", $b->satuan);
            $sheet->setCellValue("E{$row}", (float) $b->stok);
            $sheet->setCellValue("F{$row}", (float) $b->stok_minimum);
            $sheet->setCellValue("G{$row}", $b->lokasi_gudang ?? '-');
            $sheet->setCellValue("H{$row}", $status);
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
            ]);
            if ($b->stok <= $b->stok_minimum) {
                $sheet->getStyle("H{$row}")->getFont()->getColor()->setARGB('FFCC0000');
            }
            $row++;
        }

        foreach (['A','B','C','D','E','F','G','H'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new XlsxWriter($spreadsheet);
        return response()->streamDownload(
            fn () => $writer->save('php://output'),
            'data-barang-' . now()->format('Ymd') . '.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('access-barang');

        $barangs = Barang::when($request->search, fn ($q) => $q
                ->where('nama', 'like', "%{$request->search}%")
                ->orWhere('kategori', 'like', "%{$request->search}%"))
            ->orderBy('nama')->get();

        return Pdf::loadView('barang.export-pdf', compact('barangs'))
            ->setPaper('a4', 'landscape')
            ->download('data-barang-' . now()->format('Ymd') . '.pdf');
    }
}
