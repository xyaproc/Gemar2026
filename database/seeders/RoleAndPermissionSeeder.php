<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage users',
            'manage settings',
            'manage programs',
            'manage events',
            'view event registrations',
            'manage news',
            'manage galleries',
            'manage products',
            'manage volunteers',
            'manage donation campaigns',
            'manage donations',
            'manage partners',
            'manage testimonials',
            'manage banners',
            'manage members',
            'manage learning contents',
            'manage batches',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign existing permissions
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $contentAdmin = Role::firstOrCreate(['name' => 'Content Admin']);
        $contentAdmin->givePermissionTo([
            'manage programs',
            'manage news',
            'manage galleries',
            'manage partners',
            'manage testimonials',
            'manage banners',
            'manage products', // Content admin manages UMKM products
            'manage learning contents',
        ]);

        $eventAdmin = Role::firstOrCreate(['name' => 'Event Admin']);
        $eventAdmin->givePermissionTo([
            'manage events',
            'view event registrations',
            'manage batches',
        ]);

        $donationAdmin = Role::firstOrCreate(['name' => 'Donation Admin']);
        $donationAdmin->givePermissionTo([
            'manage donation campaigns',
            'manage donations',
        ]);
    }
}
