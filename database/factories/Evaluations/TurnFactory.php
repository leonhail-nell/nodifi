<?php

declare(strict_types=1);

namespace Database\Factories\Evaluations;

use App\Models\Evaluations\Example;
use Illuminate\Database\Eloquent\Factories\Factory;

class TurnFactory extends Factory
{
    public function definition(): array
    {
        return [
            'example_id' => Example::factory(),
            'turn_number' => 1,
            'query' => $this->faker->sentence().'?',
            'expected_answer' => $this->faker->paragraph(),
        ];
    }
}
