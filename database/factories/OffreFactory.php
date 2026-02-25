<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Offre>
 */
class OffreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'montant'=>$this->faker->numberBetween(1,1000),
           'status'=>$this->faker->randomElement(['en_attente','acceptee','refusee'])
        ];
    }
}
