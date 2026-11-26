<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Barang;
use App\Models\BarangMutasi;
use App\Models\Dokumentasi;
use App\Models\KeuanganTransaksi;
use App\Models\LaporanHarian;
use App\Models\Perusahaan;
use App\Models\Pekerja;
use App\Models\ProgressUpdate;
use App\Models\Proyek;
use App\Models\RabItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoProjectSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $manager = User::where('role', 'project_manager')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $partner = Perusahaan::updateOrCreate(
            ['nama' => 'PT Demo Konstruksi Indonesia'],
            [
                'jenis' => 'partner',
                'alamat' => 'Jl. Pembangunan No. 10, Bandung',
                'telepon' => '0812-0000-1234',
                'email' => 'demo@konstruksi.test',
                'pic' => 'Budi Santoso',
                'created_by' => $owner->id,
            ]
        );

        $project = Proyek::updateOrCreate(
            ['kode_proyek' => 'DEMO-PADEL-2026'],
            [
                'nama' => 'Pembangunan Lapangan Padel Demo',
                'klien' => $partner->nama,
                'perusahaan_id' => $partner->id,
                'lokasi' => 'Cigadung, Bandung',
                'nilai_kontrak' => 3943920963.88,
                'tanggal_mulai' => '2026-01-05',
                'tanggal_selesai' => '2026-12-20',
                'status' => 'berjalan',
                'progress_percent' => 48,
                'project_manager_id' => $manager->id,
                'deskripsi' => 'Data demo untuk menampilkan hubungan proyek, RAB, progress, keuangan, absensi, laporan, dan dokumentasi.',
            ]
        );
        $project->admins()->syncWithoutDetaching([$admin->id]);

        $rabItems = [
            ['kategori' => 'PEK. PERSIAPAN', 'uraian_pekerjaan' => 'Mobilisasi dan demobilisasi alat serta pekerja', 'volume' => 1, 'satuan' => 'LS', 'harga_satuan' => 10000000],
            ['kategori' => 'PEK. CIVIL LANTAI DASAR', 'uraian_pekerjaan' => 'Pekerjaan pondasi dan lantai dasar', 'volume' => 2139, 'satuan' => 'm2', 'harga_satuan' => 3000],
            ['kategori' => 'PEK. KOLOM & ATAP', 'uraian_pekerjaan' => 'Rangka struktur bangunan utama', 'volume' => 1425, 'satuan' => 'm2', 'harga_satuan' => 650000],
            ['kategori' => 'PEK. PARKIRAN', 'uraian_pekerjaan' => 'Pemasangan paving block area parkir', 'volume' => 401.45, 'satuan' => 'm2', 'harga_satuan' => 90000],
        ];
        foreach ($rabItems as $item) {
            RabItem::updateOrCreate(['proyek_id' => $project->id, 'uraian_pekerjaan' => $item['uraian_pekerjaan']], $item);
        }

        $progress = [
            ['tanggal' => '2026-02-01', 'rencana_percent' => 8, 'realisasi_percent' => 7, 'keterangan' => 'Mobilisasi dan persiapan lahan dimulai.'],
            ['tanggal' => '2026-03-01', 'rencana_percent' => 18, 'realisasi_percent' => 15, 'keterangan' => 'Pekerjaan pondasi berjalan.'],
            ['tanggal' => '2026-04-01', 'rencana_percent' => 30, 'realisasi_percent' => 27, 'keterangan' => 'Pengecoran lantai dasar selesai sebagian.'],
            ['tanggal' => '2026-05-01', 'rencana_percent' => 42, 'realisasi_percent' => 38, 'keterangan' => 'Struktur kolom mulai dikerjakan.'],
            ['tanggal' => '2026-06-01', 'rencana_percent' => 55, 'realisasi_percent' => 48, 'keterangan' => 'Rangka atap dan area lapangan berjalan.'],
        ];
        foreach ($progress as $item) {
            ProgressUpdate::updateOrCreate(
                ['proyek_id' => $project->id, 'tanggal' => $item['tanggal']],
                $item + ['created_by' => $manager->id]
            );
        }

        $barang = [];
        foreach ([
            ['nama' => 'Semen Portland', 'kategori' => 'Material', 'satuan' => 'sak', 'stok' => 120, 'stok_minimum' => 30],
            ['nama' => 'Pasir Beton', 'kategori' => 'Material', 'satuan' => 'm3', 'stok' => 18, 'stok_minimum' => 5],
            ['nama' => 'Besi Beton  D13', 'kategori' => 'Material', 'satuan' => 'batang', 'stok' => 80, 'stok_minimum' => 20],
        ] as $item) {
            $barang[] = Barang::updateOrCreate(['nama' => $item['nama']], $item);
        }
        BarangMutasi::updateOrCreate(
            ['barang_id' => $barang[0]->id, 'proyek_id' => $project->id, 'keterangan' => 'Stok awal demo'],
            ['jenis' => 'masuk', 'jumlah' => 120, 'tanggal' => '2026-05-01', 'created_by' => $admin->id]
        );

        KeuanganTransaksi::updateOrCreate(
            ['proyek_id' => $project->id, 'kategori' => 'Pembayaran termin 1'],
            ['jenis' => 'pemasukan', 'jumlah' => 1200000000, 'tanggal' => '2026-02-15', 'keterangan' => 'Pembayaran termin pertama', 'created_by' => $admin->id]
        );
        KeuanganTransaksi::updateOrCreate(
            ['proyek_id' => $project->id, 'kategori' => 'Pembelian material awal'],
            ['jenis' => 'pengeluaran', 'jumlah' => 245000000, 'tanggal' => '2026-03-10', 'keterangan' => 'Material pondasi dan lantai dasar', 'created_by' => $admin->id]
        );

        $worker = Pekerja::updateOrCreate(
            ['nama' => 'Andi Pratama', 'proyek_id' => $project->id],
            ['peran' => 'Mandor', 'no_telepon' => '0813-0000-1111', 'aktif' => true]
        );
        $workerTwo = Pekerja::updateOrCreate(
            ['nama' => 'Siti Rahma', 'proyek_id' => $project->id],
            ['peran' => 'Tukang Keramik', 'no_telepon' => '0813-0000-2222', 'aktif' => true]
        );
        Absensi::updateOrCreate(
            ['pekerja_id' => $worker->id, 'tanggal' => '2026-08-20'],
            ['proyek_id' => $project->id, 'nama_pekerja' => $worker->nama, 'peran' => $worker->peran, 'status' => 'hadir', 'jam_masuk' => '07:05:00', 'jam_keluar' => '16:00:00', 'metode' => 'manual']
        );
        Absensi::updateOrCreate(
            ['pekerja_id' => $workerTwo->id, 'tanggal' => '2026-08-20'],
            ['proyek_id' => $project->id, 'nama_pekerja' => $workerTwo->nama, 'peran' => $workerTwo->peran, 'status' => 'hadir', 'jam_masuk' => '07:12:00', 'jam_keluar' => null, 'metode' => 'manual']
        );

        LaporanHarian::updateOrCreate(
            ['proyek_id' => $project->id, 'tanggal' => '2026-08-20'],
            [
                'cuaca' => 'Cerah',
                'jumlah_tenaga_kerja' => 6,
                'tenaga_kerja' => [['jabatan' => 'Mandor', 'jumlah' => 2], ['jabatan' => 'Tukang', 'jumlah' => 4]],
                'bahan' => [['nama' => 'Semen Portland', 'status' => 'Diterima', 'satuan' => 'sak']],
                'peralatan' => [['nama' => 'Cangkul', 'jumlah' => 4], ['nama' => 'Mesin Gerinda', 'jumlah' => 1]],
                'pekerjaan' => [['uraian' => 'Pekerjaan pondasi lapangan', 'hasil' => 'Pengecoran selesai 80%', 'foto' => ['dokumentasi/demo-pondasi.svg']]],
                'progress_hari_ini' => 'Pekerjaan pondasi dan persiapan area lapangan dilanjutkan.',
                'kendala' => 'Hujan ringan pada sore hari.',
                'pekerjaan_diperiksa' => 'Pengecoran pondasi sisi timur.',
                'instruksi' => 'Pastikan curing beton dilakukan sesuai jadwal.',
                'catatan' => 'Material untuk pekerjaan berikutnya sudah disiapkan.',
                'diperiksa_oleh' => 'Lucky Aditya Surya Kusumah',
                'foto' => ['dokumentasi/demo-lapangan.svg'],
                'status' => 'submitted',
                'dibuat_oleh' => $admin->id,
            ]
        );

        Dokumentasi::updateOrCreate(
            ['proyek_id' => $project->id, 'judul' => 'Progress pondasi demo'],
            ['kategori' => 'Struktur', 'file_path' => 'dokumentasi/demo-pondasi.svg', 'tanggal' => '2026-08-20', 'uploaded_by' => $admin->id]
        );
        Dokumentasi::updateOrCreate(
            ['proyek_id' => $project->id, 'judul' => 'Area proyek demo'],
            ['kategori' => 'Lapangan', 'file_path' => 'dokumentasi/demo-lapangan.svg', 'tanggal' => '2026-08-20', 'uploaded_by' => $admin->id]
        );
    }
}
