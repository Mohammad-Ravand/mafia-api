<?php

namespace Database\Factories;

use App\Enums\RoleType;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    protected static $counter=1;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'role_' . self::$counter++,
            'type' => fake()->randomElement([RoleType::CITIZEN->value, RoleType::MAFIA->value]),
            'active' => fake()->boolean(80), // 80% chance of being active
        ];
    }
}
