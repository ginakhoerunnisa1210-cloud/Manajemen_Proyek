<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
@page { margin: 28px 32px; }
* { box-sizing: border-box; }
body { font-family: DejaVu Sans, sans-serif; color: #111; font-size: 9px; }
.header { border-bottom: 2px solid #111; padding-bottom: 10px; margin-bottom: 14px; }
.header-table { width: 100%; border-collapse: collapse; }
.logo { width: 72px; height: 72px; object-fit: contain; }
.company { text-align: center; padding: 0 12px; }
.company h1 { margin: 0 0 4px; font-size: 17px; text-transform: uppercase; }
.company p { margin: 2px 0; color: #444; font-size: 8px; }
.title { text-align: center; margin: 8px 0 14px; }
.title h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
.title p { margin: 4px 0; font-size: 9px; }
.info { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
.info td { padding: 4px 5px; border-bottom: 1px solid #ccc; }
.label { font-weight: bold; width: 17%; }
.section { margin-top: 12px; page-break-inside: avoid; }
.section h3 { background: #e9e9e9; border: 1px solid #bbb; margin: 0; padding: 6px; font-size: 10px; text-transform: uppercase; }
table.data { width: 100%; border-collapse: collapse; }
table.data th, table.data td { border: 1px solid #aaa; padding: 5px; vertical-align: top; }
table.data th { background: #f4f4f4; text-align: left; }
.two { width: 100%; border-collapse: collapse; }
.two > tbody > tr > td { width: 50%; vertical-align: top; padding-right: 6px; }
.two > tbody > tr > td:last-child { padding-right: 0; padding-left: 6px; }
.text { white-space: pre-line; border: 1px solid #aaa; padding: 7px; min-height: 40px; }
.photos { width: 100%; border-collapse: collapse; }
.photos td { width: 50%; padding: 4px; vertical-align: top; }
.photos img { width: 100%; height: 145px; object-fit: cover; border: 1px solid #aaa; }
.signature { width: 100%; border-collapse: collapse; margin-top: 35px; text-align: center; }
.signature td { width: 50%; height: 75px; vertical-align: bottom; }
.signature strong { display: block; border-top: 1px solid #111; padding-top: 5px; margin: 0 25px; }
.muted { color: #666; font-style: italic; }
</style>
</head>
<body>
<div class="header">
<table class="header-table"><tr>
<td style="width:82px;">@if($logoData)<img class="logo" src="{{ $logoData }}">@endif</td>
<td class="company"><h1>{{ $kop->nama ?? 'Perusahaan / Partner' }}</h1><p>{{ $kop->alamat ?? '-' }}</p><p>Telp: {{ $kop->telepon ?? '-' }} | Email: {{ $kop->email ?? '-' }}</p><p>NPWP: {{ $kop->npwp ?? '-' }}</p></td>
<td style="width:82px;"></td>
</tr></table>
</div>
<div class="title"><h2>Laporan Harian Proyek</h2><p>No. Dokumen: LH-{{ str_pad($laporan->id, 5, '0', STR_PAD_LEFT) }}</p></div>
<table class="info"><tr><td class="label">Nama Proyek</td><td>{{ $laporan->proyek->nama }}</td><td class="label">Hari / Tanggal</td><td>{{ $laporan->tanggal->translatedFormat('l, d F Y') }}</td></tr><tr><td class="label">Lokasi</td><td>{{ $laporan->proyek->lokasi ?? '-' }}</td><td class="label">Dibuat Oleh</td><td>{{ $laporan->pembuat->name ?? '-' }}</td></tr><tr><td class="label">Kondisi Cuaca</td><td colspan="3">{{ $laporan->cuaca ?? '-' }}</td></tr></table>
<table class="two"><tr><td><div class="section"><h3>A. Tenaga Kerja</h3><table class="data"><tr><th>Kualifikasi</th><th style="width:70px;">Jumlah</th></tr>@forelse($laporan->tenaga_kerja ?? [] as $row)<tr><td>{{ $row['jabatan'] ?? '-' }}</td><td>{{ $row['jumlah'] ?? 0 }}</td></tr>@empty<tr><td>Seluruh tenaga kerja lapangan</td><td>{{ $laporan->jumlah_tenaga_kerja }}</td></tr>@endforelse<tr><th>Total</th><th>{{ $laporan->jumlah_tenaga_kerja }}</th></tr></table></div></td><td><div class="section"><h3>B. Alat / Peralatan</h3><table class="data"><tr><th>Jenis Alat</th><th style="width:70px;">Jumlah</th></tr>@forelse($laporan->peralatan ?? [] as $row)<tr><td>{{ $row['nama'] ?? '-' }}</td><td>{{ $row['jumlah'] ?? 0 }}</td></tr>@empty<tr><td class="muted" colspan="2">Belum ada data.</td></tr>@endforelse</table></div></td></tr></table>
<div class="section"><h3>C. Penerimaan Material</h3><table class="data"><tr><th>No</th><th>Nama Material</th><th>Status</th><th>Satuan</th><th>Catatan</th></tr>@forelse($laporan->bahan ?? [] as $row)<tr><td>{{ $loop->iteration }}</td><td>{{ $row['nama'] ?? '-' }}</td><td>{{ $row['status'] ?? '-' }}</td><td>{{ $row['satuan'] ?? '-' }}</td><td>-</td></tr>@empty<tr><td class="muted" colspan="5">Belum ada data.</td></tr>@endforelse</table></div>
<div class="section">
<h3>D. Pekerjaan / Progress</h3>
<div class="text">{{ $laporan->progress_hari_ini ?? '-' }}</div>
@if($laporan->kendala)
<p><strong>Kendala:</strong><br>{{ $laporan->kendala }}</p>
@endif
@if($laporan->pekerjaan_diperiksa)
<p><strong>Pekerjaan yang diperiksa:</strong><br>{{ $laporan->pekerjaan_diperiksa }}</p>
@endif
@if($laporan->instruksi)
<p><strong>Instruksi:</strong><br>{{ $laporan->instruksi }}</p>
@endif
</div>
<div class="section">
<h3>E. Detail Pekerjaan dan Lampiran</h3>
@forelse($laporan->pekerjaan ?? [] as $work)
<table class="data" style="margin-bottom:8px;">
<tr><th style="width:30%;">{{ $loop->iteration }}. {{ $work['uraian'] ?? '-' }}</th><td>{{ $work['hasil'] ?? '-' }}</td></tr>
@if(!empty($work['foto']))
<tr><td colspan="2"><table class="photos"><tr>
@foreach($work['foto'] as $fotoPath)
@php
	$file = public_path('storage/' . $fotoPath);
	$img = is_file($file) ? 'data:' . (mime_content_type($file) ?: 'image/jpeg') . ';base64,' . base64_encode(file_get_contents($file)) : null;
@endphp
@if($img)
<td><img src="{{ $img }}"></td>
@endif
@endforeach
</tr></table></td></tr>
@endif
</table>
@empty
<p class="muted">Belum ada rincian pekerjaan.</p>
@endforelse
</div>
@if(!empty($laporan->foto))
<div class="section">
<h3>F. Dokumentasi Umum</h3>
<table class="photos"><tr>
@foreach($laporan->foto as $fotoPath)
@php
	$file = public_path('storage/' . $fotoPath);
	$img = is_file($file) ? 'data:' . (mime_content_type($file) ?: 'image/jpeg') . ';base64,' . base64_encode(file_get_contents($file)) : null;
@endphp
@if($img)
<td><img src="{{ $img }}"></td>
@endif
@endforeach
</tr></table>
</div>
@endif
<table class="signature"><tr>
<td>Dibuat Oleh,<br><br>
@php
    $ttdDibuat = null;
    if ($laporan->ttd_dibuat_path) {
        $f = public_path('storage/' . $laporan->ttd_dibuat_path);
        if (is_file($f)) $ttdDibuat = 'data:' . mime_content_type($f) . ';base64,' . base64_encode(file_get_contents($f));
    }
@endphp
@if($ttdDibuat)
<img src="{{ $ttdDibuat }}" style="max-height:60px;max-width:120px;object-fit:contain;display:block;margin:0 auto 4px;">
@else
<br><br>
@endif
<strong>{{ $laporan->pembuat->name ?? '-' }}</strong></td>
<td>Diperiksa Oleh,<br><br>
@php
    $ttdDiperiksa = null;
    if ($laporan->ttd_diperiksa_path) {
        $f = public_path('storage/' . $laporan->ttd_diperiksa_path);
        if (is_file($f)) $ttdDiperiksa = 'data:' . mime_content_type($f) . ';base64,' . base64_encode(file_get_contents($f));
    }
@endphp
@if($ttdDiperiksa)
<img src="{{ $ttdDiperiksa }}" style="max-height:60px;max-width:120px;object-fit:contain;display:block;margin:0 auto 4px;">
@else
<br><br>
@endif
<strong>{{ $laporan->diperiksa_oleh ?? '-' }}</strong></td>
</tr></table>
</body></html>
