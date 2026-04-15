<?php

namespace Database\Factories\Application;

use App\Models\Application\CommercialScenarioSecurity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommercialScenarioSecurity>
 */
class CommercialScenarioSecurityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => $this->faker->regexify('[A-Za-z0-9]{8}'),
            'description' => $this->faker->sentence(),
            'comments' => $this->faker->sentence(),
        ];
    }
}
