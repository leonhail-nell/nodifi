<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Models\Application\Group;
use App\Values\AustralianPhoneNumber;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Crm\Individual>
 */
class IndividualFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'middle_name' => $this->faker->optional()->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->email(),
            'phone' => $this->faker->randomElement([
                AustralianPhoneNumber::make($this->faker->phoneNumber()),
                AustralianPhoneNumber::make($this->faker->mobileNumber()),
            ]),
            'date_of_birth' => $this->faker->date(),
        ];
    }

    public function ownedByBrokerGroup(?Group $group = null): self
    {
        return $this->state([
            'owning_broker_group_id' => $group?->id ?: Group::factory()->make(),
        ]);
    }

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
