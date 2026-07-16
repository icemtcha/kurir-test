<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class kurirFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'handphone' => fake()->phoneNumber(),
            'plat_nomor' => fake()->optional()->bothify('? #### ??'),
            'level' => fake()->numberBetween(1, 5),
        ];
    }
}