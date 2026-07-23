<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['key' => 'history_retention_days'],
            ['value' => '30']
        );

        Setting::updateOrCreate(
            ['key' => 'default_refresh_time'],
            ['value' => '00:00']
        );
    }
}
