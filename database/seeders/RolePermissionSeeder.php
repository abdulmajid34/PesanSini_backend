<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar permission yang dibutuhkan
        $permissions = [
            'manage orders',
            'view reports',
            'manage menu',
            'manage staff',
            'use points',
        ];

        // Buat permission satu per satu
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Buat role dan assign permissions
        $owner = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $customer = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // Assign permissions ke role (gunakan syncPermissions agar tidak duplikat)
        $owner->syncPermissions(Permission::whereIn('name', ['manage orders', 'view reports', 'manage menu', 'manage staff'])->get());
        $staff->syncPermissions(Permission::where('name', 'manage orders')->get());
        $customer->syncPermissions(Permission::where('name', 'use points')->get());
    }
}
