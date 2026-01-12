<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'content' => $this->faker->paragraph(),
            'subject' => $this->faker->title(),
            'public' => false,
            'created_by_id' => User::factory(),
        ];
    }

    public function public(): static
    {
        return $this->state(fn (): array => [
            'public' => true,
        ]);
    }
}
