<?php

namespace Database\Factories;

use App\Models\Ec;
use App\Models\Niveau;
use App\Models\Personnel;
use App\Models\Salle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Programmation>
 */
class ProgrammationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code_ec' => Ec::inRandomOrder()->first()->code_ec,
            'num_salle' => Salle::inRandomOrder()->first()->num_salle,
            'code_pers' => Personnel::inRandomOrder()->first()->code_pers,
            'date' => $this->faker->date(),
            'date_debut' => $this->faker->dateTime(),
            'date_fin' => $this->faker->dateTime(),
            'nbre_heure' => $this->faker->numberBetween(10, 100),
            'statut' => $this->faker->randomElement(['EN COURS', 'EN ATTENTE', 'ACHEVER'])
        ];
    }
}
