<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create superadmin - only one superadmin should exist
        Admin::firstOrCreate(
            ['mobile' => 'superadmin@gmail.com'],
            [
                'firstname' => 'Super',
                'lastname' => 'Admin',
                'password' => 'password',
                'active' => true,
                'is_superadmin' => true,
                'image' => 'https://via.placeholder.com/640x480.png?text=Super+Admin',
            ]
        );
    }
}
