<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Scenario;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 15 roles
        Role::factory()->count(15)->create()->each(function ($role) {
            // Attach random scenarios to each role
            $scenarios = Scenario::inRandomOrder()->limit(rand(1, 5))->pluck('id');
            $role->scenarios()->attach($scenarios);
        });
    }
}
