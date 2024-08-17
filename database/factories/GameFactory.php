<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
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
            'matchid' => $this->faker->unique()->uuid(),
            'creation' => $this->faker->unixTime(),
            'duration' => $this->faker->numberBetween(600, 3600), // Tussen 10 minuten en 1 uur
            'gamemode' => $this->faker->word(),
            'mapid' => $this->faker->numberBetween(1, 5),
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ];
    }
}
