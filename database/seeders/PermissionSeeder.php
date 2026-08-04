<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public static array $modules = [
        'Employees' => [
            'view employees' => 'View employee directory & profiles',
            'create employees' => 'Create new employee profiles',
            'edit employees' => 'Edit existing employee profiles',
            'delete employees' => 'Delete employee records',
            'export employees' => 'Export employee list as CSV',
        ],
        'Departments' => [
            'view departments' => 'View department listings',
            'create departments' => 'Create new departments',
            'edit departments' => 'Edit departments',
            'delete departments' => 'Delete departments',
        ],
        'Designations' => [
            'view designations' => 'View designation listings',
            'create designations' => 'Create new designations',
            'edit designations' => 'Edit designations',
            'delete designations' => 'Delete designations',
        ],
        'Attendance' => [
            'view attendance' => 'View daily & monthly attendance logs',
            'create attendance' => 'Punch check-in / check-out',
            'edit attendance' => 'Edit attendance time logs',
            'delete attendance' => 'Delete attendance entries',
            'export attendance' => 'Export attendance logs as CSV',
        ],
        'Shifts' => [
            'view shifts' => 'View company shifts',
            'create shifts' => 'Create company shifts',
            'edit shifts' => 'Edit company shifts',
            'delete shifts' => 'Delete company shifts',
        ],
        'Holidays' => [
            'view holidays' => 'View holiday calendar',
            'create holidays' => 'Create company holidays',
            'edit holidays' => 'Edit company holidays',
            'delete holidays' => 'Delete company holidays',
        ],
        'Leave Management' => [
            'view leave' => 'View leave applications & balances',
            'create leave' => 'Apply for leave',
            'edit leave' => 'Modify leave applications',
            'delete leave' => 'Delete leave records',
            'approve leave' => 'Approve employee leave applications',
            'reject leave' => 'Reject employee leave applications',
            'manage leave types' => 'Configure leave types & caps',
            'manage leave balances' => 'Adjust employee leave balances',
        ],
        'Salary & Payroll' => [
            'view salary' => 'View salary structures & payslips',
            'create salary' => 'Configure employee salary structures',
            'edit salary' => 'Edit salary structures',
            'delete salary' => 'Delete salary records',
            'generate salary' => 'Generate single & bulk monthly payroll',
            'download payslip' => 'Download printable PDF payslips',
        ],
        'Assets & Inventory' => [
            'view assets' => 'View asset catalog & allocations',
            'create assets' => 'Add new company assets',
            'edit assets' => 'Edit asset details',
            'delete assets' => 'Delete asset entries',
            'assign assets' => 'Assign or return assets to employees',
        ],
        'Recruitment' => [
            'view recruitment' => 'View job listings & candidate pipeline',
            'create recruitment' => 'Create new job listings',
            'edit recruitment' => 'Edit job listings',
            'delete recruitment' => 'Delete job listings',
            'manage applicants' => 'Update applicant status & hire candidates',
        ],
        'Reports & Analytics' => [
            'view reports' => 'Access HR Reports & Analytics dashboard',
            'export reports' => 'Export analytical reports as CSV',
        ],
        'Kudos & Rewards' => [
            'view kudos' => 'View Kudos Recognition Wall & Leaderboard',
            'send kudos' => 'Send recognition badges to colleagues',
            'delete kudos' => 'Remove kudos posts',
        ],
        'User Management' => [
            'view users' => 'View system user accounts',
            'create users' => 'Create system user accounts',
            'edit users' => 'Edit system user accounts',
            'delete users' => 'Delete user accounts',
        ],
        'Roles & Permissions' => [
            'view roles' => 'View roles list',
            'create roles' => 'Create new security roles',
            'edit roles' => 'Edit security roles & permissions matrix',
            'delete roles' => 'Delete security roles',
            'view permissions' => 'View system permissions catalog',
            // 'create permissions' => 'Create new permissions',
            // 'edit permissions' => 'Edit permissions',
            // 'delete permissions' => 'Delete permissions',
        ],
        'System Settings' => [
            'view settings' => 'View system settings',
            'edit settings' => 'Modify platform settings & configurations',
        ],
    ];

    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Seed all permissions
        foreach (self::$modules as $moduleName => $permissions) {
            foreach ($permissions as $permissionName => $description) {
                Permission::findOrCreate($permissionName, 'web');
            }
        }

        // Keep legacy backward-compatible broad permissions
        $legacyPermissions = [
            'manage users', 'manage roles', 'manage permissions',
            'manage employees', 'manage attendance', 'manage salary',
            'manage assets', 'manage recruitment', 'manage settings',
            'manage departments', 'manage designations', 'manage holidays',
            'create folders', 'upload files', 'share files', 'rename files',
            'delete files', 'view files', 'download files',
        ];
        foreach ($legacyPermissions as $legacy) {
            Permission::findOrCreate($legacy, 'web');
        }

        // Grant ALL permissions to Admin & Super Admin roles
        $allPermissionNames = Permission::pluck('name')->toArray();

        $adminRole = Role::findOrCreate('Admin', 'web');
        $adminRole->syncPermissions($allPermissionNames);

        $superAdminRole = Role::findOrCreate('Super Admin', 'web');
        $superAdminRole->syncPermissions($allPermissionNames);

        // HR Manager Role Defaults
        $hrRole = Role::findOrCreate('HR Manager', 'web');
        $hrPermissions = [
            'view employees', 'create employees', 'edit employees', 'export employees',
            'view departments', 'create departments', 'edit departments',
            'view designations', 'create designations', 'edit designations',
            'view attendance', 'create attendance', 'edit attendance', 'export attendance',
            'view holidays', 'create holidays', 'edit holidays',
            'view shifts', 'create shifts', 'edit shifts',
            'view leave', 'create leave', 'approve leave', 'reject leave', 'manage leave types', 'manage leave balances',
            'view salary', 'create salary', 'edit salary', 'generate salary', 'download payslip',
            'view assets', 'create assets', 'edit assets', 'assign assets',
            'view recruitment', 'create recruitment', 'edit recruitment', 'manage applicants',
            'view reports', 'export reports',
            'view kudos', 'send kudos',
        ];
        $hrRole->syncPermissions($hrPermissions);

        // Employee Role Defaults
        $empRole = Role::findOrCreate('Employee', 'web');
        $empPermissions = [
            'view attendance', 'create attendance',
            'view leave', 'create leave',
            'view salary', 'download payslip',
            'view kudos', 'send kudos',
        ];
        $empRole->syncPermissions($empPermissions);
    }
}
