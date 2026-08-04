<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        if (Shift::count() === 0) {
            Shift::create([
                'name' => 'General Shift',
                'code' => 'GEN',
                'start_time' => '09:00:00',
                'end_time' => '18:00:00',
                'break_duration_mins' => 60,
                'half_day_hours' => 4.00,
                'full_day_hours' => 8.00,
                'grace_period_mins' => 15,
                'is_default' => true,
                'status' => 'active',
                'description' => 'Standard company shift timing (9:00 AM to 6:00 PM)',
            ]);

            Shift::create([
                'name' => 'Morning Shift',
                'code' => 'MORN',
                'start_time' => '06:00:00',
                'end_time' => '15:00:00',
                'break_duration_mins' => 60,
                'half_day_hours' => 4.00,
                'full_day_hours' => 8.00,
                'grace_period_mins' => 15,
                'is_default' => false,
                'status' => 'active',
                'description' => 'Early morning operational shift (6:00 AM to 3:00 PM)',
            ]);

            Shift::create([
                'name' => 'Evening Shift',
                'code' => 'EVE',
                'start_time' => '14:00:00',
                'end_time' => '23:00:00',
                'break_duration_mins' => 60,
                'half_day_hours' => 4.00,
                'full_day_hours' => 8.00,
                'grace_period_mins' => 15,
                'is_default' => false,
                'status' => 'active',
                'description' => 'Second operational shift (2:00 PM to 11:00 PM)',
            ]);
        }
    }
}
