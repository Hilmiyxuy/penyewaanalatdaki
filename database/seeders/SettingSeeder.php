<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'late_fee_multiplier' => '1',
            'damage_light_percent' => '25',
            'damage_heavy_percent' => '75',
            'lost_percent' => '100',
            'business_name' => 'Sagara Outdoor',
            'business_phone' => '0831-2495-6150',
            'business_address' => 'Jl. Raya Trunojoyo Telang, Depan Greja Telang Kamal',
            'business_tiktok' => 'sagara.outdoor',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
