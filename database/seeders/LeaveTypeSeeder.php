<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Casual Leave',
                'max_per_year' => 12,
                'carry_forward' => false,
            ],
            [
                'name' => 'Sick Leave',
                'max_per_year' => 10,
                'carry_forward' => true,
            ],
            [
                'name' => 'Paid Leave',
                'max_per_year' => 15,
                'carry_forward' => true,
            ],
            [
                'name' => 'Maternity Leave',
                'max_per_year' => 90,
                'carry_forward' => false,
            ],
            [
                'name' => 'Paternity Leave',
                'max_per_year' => 7,
                'carry_forward' => false,
            ],
        ];

        foreach ($types as $type) {
            LeaveType::updateOrCreate(['name' => $type['name']], $type);
        }
    }
}
