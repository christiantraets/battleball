<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Participant>
 */
class ParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(),
            'game_id' => \App\Models\Game::factory(), // Verwijzing naar de Game factory
            'player_id' => \App\Models\Player::factory(), // Verwijzing naar de Player factory
            'playerId' => $this->faker->unique()->uuid(),
            'gamescore' => $this->faker->numberBetween(0, 1000),
            'totaltimestunned' => $this->faker->numberBetween(0, 300),
            'totalpoweruppickups' => $this->faker->numberBetween(0, 50),
            'totalpowerupactivations' => $this->faker->numberBetween(0, 50),
            'totaltitelcleaned' => $this->faker->numberBetween(0, 100),
            'totaltitlescoloured' => $this->faker->numberBetween(0, 100),
            'totaltilesstolen' => $this->faker->numberBetween(0, 100),
            'totaltileslocked' => $this->faker->numberBetween(0, 100),
            'totaltilescolouredforopponnents' => $this->faker->numberBetween(0, 100),
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ];
    }
}
