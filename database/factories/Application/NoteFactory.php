<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'content' => $this->faker->paragraph(),
            'public' => false,
        ];
    }

    public function public(): static
    {
        return $this->state(fn (): array => [
            'public' => true,
        ]);
    }
}
