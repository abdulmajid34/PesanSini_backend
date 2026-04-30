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

        // Buat permissions (opsional, bisa juga langsung assign ke role)
        Permission::create(['name' => 'manage orders']);
        Permission::create(['name' => 'view reports']);
        Permission::create(['name' => 'manage menu']);
        Permission::create(['name' => 'manage staff']);
        Permission::create(['name' => 'use points']);

        // Buat roles
        $owner = Role::create(['name' => 'owner']);
        $staff = Role::create(['name' => 'staff']);
        $customer = Role::create(['name' => 'customer']);

        $owner->givePermissionTo(['manage orders', 'view reports', 'manage menu', 'manage staff']);
        $staff->givePermissionTo(['manage orders']);
        $customer->givePermissionTo(['use points']);
    }
}
