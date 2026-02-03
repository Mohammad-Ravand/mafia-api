<?php

namespace Database\Factories;

use App\Enums\GameTurnType;
use App\Models\Game;
use App\Models\GameTurn;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GameTurn>
 */
class GameTurnFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = GameTurn::class;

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
            'game_id' => Game::factory(),
            'type' => $this->faker->randomElement([GameTurnType::DAY, GameTurnType::NIGHT]),
            'player_count' => $playerCount,
            'total_time' => $this->faker->randomElement([30, 60, 90, 120, 180]),
            'voting_open' => $this->faker->boolean(),
            'citizen_count' => $citizenCount,
            'mafia_count' => $mafiaCount,
        ];
    }

    /**
     * Indicate that the turn is day.
     */
    public function day(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => GameTurnType::DAY,
        ]);
    }

    /**
     * Indicate that the turn is night.
     */
    public function night(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => GameTurnType::NIGHT,
        ]);
    }

    /**
     * Indicate that voting is open.
     */
    public function votingOpen(): static
    {
        return $this->state(fn (array $attributes) => [
            'voting_open' => true,
        ]);
    }

    /**
     * Indicate that voting is closed.
     */
    public function votingClosed(): static
    {
        return $this->state(fn (array $attributes) => [
            'voting_open' => false,
        ]);
    }
}
