<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Scenario;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Game::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $playerCount = $this->faker->numberBetween(6, 20);
        $mafiaCount = $this->faker->numberBetween(1, intval($playerCount / 3));
        $citizenCount = $playerCount - $mafiaCount;

        return [
            'creator_id' => User::factory(),
            'scenario_id'    => Scenario::factory(), // ✅ REQUIRED
            'name' => $this->faker->words(3, true),
            'status' => $this->faker->randomElement([Game::STATUS_WAITING, Game::STATUS_PROCESSING, Game::STATUS_ENDED]),
            'code' => strtoupper($this->faker->unique()->bothify('GAME-####-????')),
            'turn_time' => $this->faker->randomElement([30, 60, 90, 120, 180]),
            'player_count' => $playerCount,
            'citizen_count' => $citizenCount,
            'mafia_count' => $mafiaCount,
        ];
    }

    /**
     * Indicate that the game is waiting.
     */
    public function waiting(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Game::STATUS_WAITING,
        ]);
    }

    /**
     * Indicate that the game is processing.
     */
    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Game::STATUS_PROCESSING,
        ]);
    }

    /**
     * Indicate that the game has ended.
     */
    public function ended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Game::STATUS_ENDED,
        ]);
    }
}
