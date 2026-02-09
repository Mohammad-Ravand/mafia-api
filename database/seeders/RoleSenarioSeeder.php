<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Scenario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSenarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $senarios = Scenario::all();
        $roles = Role::all();

        foreach ($senarios as $senarioKey => $senario) {
            $senario->roles()->attach($roles->random(10));
        }
    }
}
