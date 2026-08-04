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
        Setting::setValue('geofencing_enabled', '1');
        Setting::setValue('office_latitude', '23.004729');
        Setting::setValue('office_longitude', '72.648946');
        Setting::setValue('office_radius', '100');
    }
}
