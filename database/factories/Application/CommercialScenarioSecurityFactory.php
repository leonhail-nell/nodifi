<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\CommercialScenarioSecurity>
 */
class CommercialScenarioSecurityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'description' => $this->faker->sentence(),
            'comments' => $this->faker->sentence(),
        ];
    }
}
