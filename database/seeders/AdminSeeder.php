<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name'      => 'Admin',
            'email'     => 'admin@bakhshpos.com',
            'phone'     => '03001234567',
            'role'      => 'admin',
            'is_active' => true,
            'password'  => Hash::make('admin123'),
        ]);

        // Create Pharmacist User
        User::create([
            'name'      => 'Pharmacist',
            'email'     => 'pharmacist@bakhshpos.com',
            'phone'     => '03007654321',
            'role'      => 'pharmacist',
            'is_active' => true,
            'password'  => Hash::make('pharma123'),
        ]);
    }
}
