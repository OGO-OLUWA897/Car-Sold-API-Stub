<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SaleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'manufacturer' => $this->faker->company,
            'country' => $this->faker->countryCode,
            'introduced' => $this->faker->year,
            'quantity' => $this->faker->numberBetween(100, 10000),
        ];
    }
}
