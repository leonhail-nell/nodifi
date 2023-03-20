<?php

namespace Database\Factories\Central;

use App\Models\Central\Lender;
use App\Nodifi\Enum\Values\State;
use Illuminate\Database\Eloquent\Factories\Factory;

class LenderContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'lender_id' => Lender::factory(),
            'type' => $this->faker->randomElement(['Broker Support', 'Customer Support', 'Individual']),
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'position' => $this->faker->word(),
            'state' => $this->faker->randomElement([
                ['sa', 'nsw', 'qld'],
                ['sa', 'nt', 'tas'],
                ['vic', 'wa'],
                ['vic', 'nsw'],
            ]),
        ];
    }
}
