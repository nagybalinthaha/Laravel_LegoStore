<?php

namespace Database\Factories;

use App\Models\Lego;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lego>
 */
class LegoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => $this->faker->sentence(5, true),
            'name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 1, 1000),
            'stock' => $this->faker->numberBetween(1, 10),
            'exclusive' => $this->faker->boolean(35),
        ];
    }
}

