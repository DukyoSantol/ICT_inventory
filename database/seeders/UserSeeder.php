<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $managerRole = Role::create(['name' => 'manager']);
        $staffRole = Role::create(['name' => 'staff']);
        $viewerRole = Role::create(['name' => 'viewer']);

        // Create permissions
        $permissions = [
            'view_products', 'create_products', 'edit_products', 'delete_products',
            'view_categories', 'create_categories', 'edit_categories', 'delete_categories',
            'view_inventory', 'adjust_inventory', 'transfer_inventory',
            'view_orders', 'create_orders', 'edit_orders', 'delete_orders',
            'view_suppliers', 'create_suppliers', 'edit_suppliers', 'delete_suppliers',
            'view_reports',
            'view_users', 'create_users', 'edit_users', 'delete_users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        $managerRole->givePermissionTo([
            'view_products', 'create_products', 'edit_products',
            'view_categories', 'create_categories', 'edit_categories',
            'view_inventory', 'adjust_inventory', 'transfer_inventory',
            'view_orders', 'create_orders', 'edit_orders',
            'view_suppliers', 'create_suppliers', 'edit_suppliers',
            'view_reports',
        ]);
        $staffRole->givePermissionTo([
            'view_products', 'create_products', 'edit_products',
            'view_categories',
            'view_inventory', 'adjust_inventory',
            'view_orders', 'create_orders', 'edit_orders',
            'view_suppliers',
        ]);
        $viewerRole->givePermissionTo([
            'view_products',
            'view_categories',
            'view_inventory',
            'view_orders',
            'view_suppliers',
            'view_reports',
        ]);

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create manager user
        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'manager@inventory.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $manager->assignRole('manager');

        // Create staff users
        User::factory(5)->create()->each(fn($user) => $user->assignRole('staff'));
    }
}
