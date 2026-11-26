<?php

namespace App\Http\Controllers;

use App\Models\PengaturanPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function index()
    {
        $this->authorize('manage-settings');
        $pengaturan = PengaturanPerusahaan::current();
        return view('settings.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $this->authorize('manage-settings');
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string'],
            'npwp' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'telepon' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $pengaturan = PengaturanPerusahaan::current();

        if ($request->hasFile('logo')) {
            $dir = public_path('storage/logo');
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $name = Str::random(40) . '.' . $request->file('logo')->extension();
            $request->file('logo')->move($dir, $name);
            $data['logo_path'] = 'logo/' . $name;
        }
        unset($data['logo']);

        $pengaturan->update($data);

        return back()->with('success', 'Identitas perusahaan berhasil diperbarui.');
    }
}
