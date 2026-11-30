<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Tampilkan konfigurasi usaha dan aturan denda (khusus Admin).
     */
    public function index(): View
    {
        $settings = [
            'business_name' => Setting::get('business_name', 'Sagara Outdoor'),
            'business_phone' => Setting::get('business_phone', '081234567890'),
            'business_address' => Setting::get('business_address', 'Jl. Rinjani No. 10, Malang, Jawa Timur'),
            'late_fee_multiplier' => Setting::get('late_fee_multiplier', '1'),
            'damage_light_percent' => Setting::get('damage_light_percent', '25'),
            'damage_heavy_percent' => Setting::get('damage_heavy_percent', '75'),
            'lost_percent' => Setting::get('lost_percent', '100'),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Simpan perubahan pengaturan usaha dan formula denda.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'business_phone' => ['required', 'string', 'max:50'],
            'business_address' => ['required', 'string', 'max:500'],
            'late_fee_multiplier' => ['required', 'numeric', 'min:0', 'max:10'],
            'damage_light_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'damage_heavy_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'lost_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'business_name.required' => 'Nama usaha mitra wajib diisi.',
            'business_phone.required' => 'Nomor kontak usaha wajib diisi.',
            'business_address.required' => 'Alamat usaha wajib diisi.',
            'late_fee_multiplier.required' => 'Faktor pengali denda keterlambatan wajib diisi.',
            'damage_light_percent.required' => 'Persentase denda rusak ringan wajib diisi.',
            'damage_heavy_percent.required' => 'Persentase denda rusak berat wajib diisi.',
            'lost_percent.required' => 'Persentase denda kehilangan wajib diisi.',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, (string) $value);
        }

        return redirect()->route('settings.index')
            ->with('success', 'Konfigurasi usaha dan parameter denda berhasil diperbarui.');
    }
}
