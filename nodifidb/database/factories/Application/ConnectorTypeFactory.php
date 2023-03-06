<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ConnectorTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'slug' => Str::slug($this->faker->sentence()),
            'lender_submission_flow_slug' => Str::slug($this->faker->sentence()),
        ];
    }

    public function active()
    {
        return $this->state(fn () => [
            'active' => true,
        ]);
    }

    public function inactive()
    {
        return $this->state(fn () => [
            'active' => false,
        ]);
    }
}
