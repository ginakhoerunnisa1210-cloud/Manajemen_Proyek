{{--
    Partial: Kop surat PDF
    Variables: $perusahaan (Perusahaan|null), $proyek
    Fallback ke PengaturanPerusahaan jika $perusahaan null.
--}}
@php
use App\Models\PengaturanPerusahaan;

if ($perusahaan) {
    $kop_nama    = $perusahaan->nama;
    $kop_alamat  = $perusahaan->alamat ?? '';
    $kop_telepon = $perusahaan->telepon ?? '';
    $kop_website = $perusahaan->website ?? '';
    $kop_npwp    = $perusahaan->npwp ?? '';
    $kop_logo    = $perusahaan->logo_path ? public_path('storage/' . $perusahaan->logo_path) : null;
} else {
    $p           = PengaturanPerusahaan::current();
    $kop_nama    = $p->nama_perusahaan;
    $kop_alamat  = $p->alamat ?? '';
    $kop_telepon = $p->telepon ?? '';
    $kop_website = '';
    $kop_npwp    = $p->npwp ?? '';
    $kop_logo    = $p->logo_path ? storage_path('app/public/' . $p->logo_path) : null;
}

// Split alamat max 2 baris
$kop_al = trim($kop_alamat);
if (str_contains($kop_al, "\n")) {
    $kop_lines = array_map('trim', explode("\n", $kop_al, 2));
} elseif (strlen($kop_al) > 80) {
    $pos = strrpos(substr($kop_al, 0, 70), ' ') ?: 70;
    $kop_lines = [trim(substr($kop_al, 0, $pos)), trim(substr($kop_al, $pos))];
} else {
    $kop_lines = [$kop_al, ''];
}
@endphp
<table style="width:100%;border-bottom:2px solid #333;padding-bottom:8px;margin-bottom:14px;border-collapse:collapse;">
    <tr>
        @if($kop_logo && file_exists($kop_logo))
        <td style="width:72px;vertical-align:middle;padding-right:10px;">
            <img src="{{ $kop_logo }}" style="height:58px;width:auto;"/>
        </td>
        @endif
        <td style="vertical-align:top;">
            <div style="font-size:15px;font-weight:bold;text-transform:uppercase;margin-bottom:2px;">
                {{ $kop_nama }}
            </div>
            @if($kop_lines[0])
            <div style="font-size:8.5px;color:#444;line-height:1.5;">{{ $kop_lines[0] }}</div>
            @endif
            @php
                $baris2 = array_filter([
                    $kop_lines[1] ?? '',
                    $kop_website,
                    $kop_telepon ? 'Telp. '.$kop_telepon : '',
                ]);
            @endphp
            @if(!empty($baris2))
            <div style="font-size:8.5px;color:#444;line-height:1.5;">{{ implode('  ', $baris2) }}</div>
            @endif
            @if($kop_npwp)
            <div style="font-size:8.5px;color:#444;line-height:1.5;">Nomor NPWP : {{ $kop_npwp }}</div>
            @endif
        </td>
    </tr>
</table>
