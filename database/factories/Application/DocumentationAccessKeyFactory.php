<?php

namespace Database\Factories\Application;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\DocumentationAccessKey>
 */
class DocumentationAccessKeyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'name' => $this->faker->word(),
        ];
    }

    public function active(): self
    {
        return $this->state([
            'active' => true,
        ]);
    }

    public function expired(): self
    {
        return $this->state([
            'expires_at' => Date::now()->subMinute(),
        ]);
    }
}
