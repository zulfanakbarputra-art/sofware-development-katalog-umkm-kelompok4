<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['setting' => Setting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'whatsapp_number' => ['required', 'regex:/^(\+?62|0)[\s-]*8[\d\s-]{7,14}$/'],
            'address' => ['required', 'max:255'],
            'opening_hours' => ['required', 'max:255'],
            'map_embed_code' => ['required', function ($attribute, $value, $fail) {
                if (Setting::mapSrcFromIframe($value) === null) {
                    $fail('Map lokasi harus berupa kode iframe dari Sematkan peta di Google Maps');
                }
            }],
        ], [
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi',
            'whatsapp_number.regex' => 'Nomor WhatsApp tidak valid',
            'address.required' => 'Alamat wajib diisi',
            'address.max' => 'Alamat maksimal 255 karakter',
            'opening_hours.required' => 'Jam buka wajib diisi',
            'opening_hours.max' => 'Jam buka maksimal 255 karakter',
            'map_embed_code.required' => 'Map lokasi wajib diisi',
        ]);

        Setting::current()->update([
            'whatsapp_number' => $data['whatsapp_number'],
            'address' => $data['address'],
            'opening_hours' => $data['opening_hours'],
            'map_embed_url' => Setting::mapSrcFromIframe($data['map_embed_code']),
        ]);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Info usaha berhasil disimpan');
    }
}
