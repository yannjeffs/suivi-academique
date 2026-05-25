<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ue>
 */
class UeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code_ue' => $this->faker->unique()->bothify('UE###'),
            'label_ue' => $this->faker->words(3, true),
            'desc_ue' => $this->faker->sentence(),
            'code_niveau' => $this->faker->numberBetween(1, 200),
        ];
    }
}
