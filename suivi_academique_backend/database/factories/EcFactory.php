<?php

namespace Database\Factories;

use App\Models\Ec;
use App\Models\Ue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ec>
 */
class EcFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code_ec' => $this->faker->unique()->bothify('EC###'),
            'label_ec' => $this->faker->words(3, true),
            'desc_ec' => $this->faker->sentence(),
            'nbh_ec' => $this->faker->numberBetween(1, 3),
            'nbc_ec' => $this->faker->numberBetween(1, 10),
            'code_ue' => Ue::inRandomOrder()->first()->code_ue,
        ];
    }
}
