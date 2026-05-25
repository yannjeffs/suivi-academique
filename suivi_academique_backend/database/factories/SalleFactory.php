<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\salle>
 */
class SalleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'num_salle' => $this->faker->unique()->bothify('SALLE-####'),
            'contenance' => $this->faker->numberBetween(10, 50),
            'statut' => $this->faker->randomElement(['disponible', 'non disponible'])
        ];
    }
}
