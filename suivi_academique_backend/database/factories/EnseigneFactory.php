<?php

namespace Database\Factories;

use App\Models\Ec;
use App\Models\Personnel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\enseigne>
 */
class EnseigneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code_pers' => Personnel::inRandomOrder()->first()->code_pers ?? Personnel::factory(),
            'code_ec' => Ec::inRandomOrder()->first()->code_ec ?? Ec::factory(),
        ];
    }
}
