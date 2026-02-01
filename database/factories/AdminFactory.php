<?php

namespace Database\Factories;

use App\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition()
    {
        return [
            'firstname' => $this->faker->firstName,
            'lastname' => $this->faker->lastName,
            'mobile' => $this->faker->unique()->phoneNumber,
            'password' => 'password',
            'active' => true,
            'is_superadmin' => false,
            'image' => $this->faker->imageUrl(640, 480, 'people'),
        ];
    }

    /**
     * Indicate that the admin is a superadmin.
     */
    public function superadmin()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_superadmin' => true,
            ];
        });
    }
}
