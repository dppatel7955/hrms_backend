<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::findOrCreate('admin', 'web');
        $hrRole = Role::findOrCreate('hr', 'web');
        $managerRole = Role::findOrCreate('manager', 'web');
        $employeeRole = Role::findOrCreate('employee', 'web');

        $hrPermissions = [
            'manage employees',
            'manage attendance',
            'manage recruitment',
            'manage departments',
            'manage designations',
            'manage assets',
            'manage salary',
            'manage holidays',
            'create folders',
            'upload files',
            'share files',
            'rename files',
            'delete files',
            'view files',
            'download files',
        ];

        foreach ($hrPermissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        $managerPermissions = [
            'manage attendance',
            'manage assets',
            'manage salary',
            'create folders',
            'upload files',
            'share files',
            'rename files',
            'delete files',
            'view files',
            'download files',
        ];

        foreach ($managerPermissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        $employeePermissions = [
            'view files',
            'download files',
            'upload files',
        ];

        foreach ($employeePermissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        $allPermissions = Permission::all();
        $adminRole->syncPermissions($allPermissions);
        $hrRole->syncPermissions(Permission::whereIn('name', $hrPermissions)->get());
        $managerRole->syncPermissions(Permission::whereIn('name', $managerPermissions)->get());
        $employeeRole->syncPermissions(Permission::whereIn('name', $employeePermissions)->get());
    }
}
