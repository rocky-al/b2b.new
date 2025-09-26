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
            ['setting_key' => 'Email', 'setting_value' => 'test@example.com'],
            ['setting_key' => 'Phone', 'setting_value' => '+91 9876543210'],
            ['setting_key' => 'Instagram', 'setting_value' => 'https://instagram.com/yourpage'],
            ['setting_key' => 'X', 'setting_value' => 'https://x.com/yourprofile'],
            ['setting_key' => 'Facebook', 'setting_value' => 'https://facebook.com/yourpage'],
        ];

        foreach ($settings as $data) {
            Setting::updateOrCreate(
                ['setting_key' => $data['setting_key']],
                ['setting_value' => $data['setting_value']]
            );
        }
    }
}
