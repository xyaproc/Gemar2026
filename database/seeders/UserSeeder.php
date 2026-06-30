<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        $superAdmin = User::firstOrCreate([
            'email' => 'superadmin@gemar.org',
        ], [
            'name' => 'Super Admin GEMAR',
            'password' => Hash::make('password'),
        ]);
        $superAdmin->syncRoles(['Super Admin']);

        // Content Admin
        $contentAdmin = User::firstOrCreate([
            'email' => 'content@gemar.org',
        ], [
            'name' => 'Content Admin GEMAR',
            'password' => Hash::make('password'),
        ]);
        $contentAdmin->syncRoles(['Content Admin']);

        // Event Admin
        $eventAdmin = User::firstOrCreate([
            'email' => 'event@gemar.org',
        ], [
            'name' => 'Event Admin GEMAR',
            'password' => Hash::make('password'),
        ]);
        $eventAdmin->syncRoles(['Event Admin']);

        // Donation Admin
        $donationAdmin = User::firstOrCreate([
            'email' => 'donation@gemar.org',
        ], [
            'name' => 'Donation Admin GEMAR',
            'password' => Hash::make('password'),
        ]);
        $donationAdmin->syncRoles(['Donation Admin']);
    }
}
