<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Seeder;

class DummyOneOffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Multiple Departments
        $departments = [
            'IT' => 'Information Technology department.',
            'Finance' => 'Finance and accounting department.',
            'Sales' => 'Sales and business development.',
            'Marketing' => 'Marketing and communications.',
            'Operations' => 'Operations and logistics.',
            'Testing & QA' => 'Quality Assurance and software testing department.',
        ];

        foreach ($departments as $name => $desc) {
            Department::firstOrCreate(
                ['name' => $name],
                ['description' => $desc, 'status' => 1]
            );
        }

        // 2. Create Multiple Designations
        $designations = [
            'Developer' => 'Software developer and engineer.',
            'Accountant' => 'Financial accountant.',
            'Sales Executive' => 'Sales and account management.',
            'Marketing Manager' => 'Marketing strategy and execution.',
            'Operations Lead' => 'Operations management.',
            'Automation Engineer' => 'Specialist in automated testing frameworks.',
        ];

        foreach ($designations as $name => $desc) {
            Designation::firstOrCreate(
                ['name' => $name],
                ['description' => $desc, 'status' => 1]
            );
        }

    }
}
