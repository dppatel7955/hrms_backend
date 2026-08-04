<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Departments and Designations (ensure at least one exists)
        $departments = Department::all();
        $designations = Designation::all();
        $counter = 1;

        // Create 25 Regular Employees
        for ($i = 1; $i <= 25; $i++) {
            $email = "employee{$i}@example.com";
            if (!User::where('email', $email)->exists()) {
                $empUser = User::create([
                    'name' => "Employee {$i}",
                    'email' => $email,
                    'password' => Hash::make('12345678'),
                    'department_id' => $departments->random()->id,
                    'designation_id' => $designations->random()->id,
                    'employee_code' => User::generateNextEmployeeCode(),
                    'email_verified_at' => now(),
                ]);
                $empUser->assignRole('employee');
            }
        }

        // Create 1 HR
        $hrEmail = 'hr.staff@example.com';
        if (!User::where('email', $hrEmail)->exists()) {
            $hrUser = User::create([
                'name' => 'HR Staff',
                'email' => $hrEmail,
                'password' => Hash::make('12345678'),
                'department_id' => $departments->random()->id,
                'designation_id' => $designations->random()->id,
                'employee_code' => User::generateNextEmployeeCode(),
                'email_verified_at' => now(),
            ]);
            $hrUser->assignRole('hr');
        }

        // Create 3 Managers
        for ($i = 1; $i <= 3; $i++) {
            $mgrEmail = "manager{$i}@example.com";
            if (!User::where('email', $mgrEmail)->exists()) {
                $mgrUser = User::create([
                    'name' => "Manager {$i}",
                    'email' => $mgrEmail,
                    'password' => Hash::make('12345678'),
                    'department_id' => $departments->random()->id,
                    'designation_id' => $designations->random()->id,
                    'employee_code' => User::generateNextEmployeeCode(),
                    'email_verified_at' => now(),
                ]);
                $mgrUser->assignRole('manager');
            }
        }
    }
}
