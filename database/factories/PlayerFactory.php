<?php

namespace Database\Factories;

use App\Models\Player;
use App\Models\Game;
use App\Models\User;
use App\Enums\PlayerStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlayerFactory extends Factory
{
    protected $model = Player::class;

    public function definition(): array
    {
        return [
            'game_id'  => Game::factory(),
            'user_id'  => User::factory(),
            'role_id'  => null,
            'is_alive' => true,
            'status'   => PlayerStatus::PENDING->value,
        ];
    }

    /**
     * Player is dead
     */
    public function dead(): static
    {
        return $this->state(fn () => [
            'is_alive' => false,
        ]);
    }

    public function withRole(int $roleId): static
    {
        return $this->state(fn () => [
            'role_id' => $roleId,
        ]);
    }

    public function withUser(int $userId): static
    {
        return $this->state(fn () => [
            'user_id' => $userId,
        ]);
    }


    /**
     * Player status helpers
     */
    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => PlayerStatus::PENDING->value,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'status' => PlayerStatus::CONFIRMED->value,
        ]);
    }
}
