<?php

declare(strict_types=1);

namespace Database\Factories\Evaluations;

use Illuminate\Database\Eloquent\Factories\Factory;

class DatasetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'version' => 1,
            'description' => $this->faker->sentence(),
        ];
    }
}
