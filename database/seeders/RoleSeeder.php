<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Buat Roles
        $roleUser = Role::create(['name' => 'user']);
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleOwner = Role::create(['name' => 'owner']);

        // Buat Akun Owner Default
        $owner = User::create([
            'name' => 'Super Owner',
            'email' => 'owner@futsal.com',
            'phone' => '081234567890',
            'password' => Hash::make('password123'),
        ]);
        $owner->assignRole($roleOwner);

        // Buat Akun Admin Default
        $admin = User::create([
            'name' => 'Admin Lapangan',
            'email' => 'admin@futsal.com',
            'phone' => '081234567891',
            'password' => Hash::make('password123'),
        ]);
        $admin->assignRole($roleAdmin);
    }
}
