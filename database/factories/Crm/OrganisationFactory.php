<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Models\Application\Group;
use App\Nodifi\Enum\Kinds\Business;
use App\Values\AustralianPhoneNumber;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Crm\Organisation>
 */
class OrganisationFactory extends Factory
{
    public function definition(): array
    {
        $company = $this->faker->company();

        return [
            'kind_id' => $this->faker->randomElement([
                Business::company(),
                Business::partnership(),
                Business::trust(),
            ]),
            'legal_name' => $company.' '.$this->faker->companySuffix(),
            'business_name' => $company,
            'phone' => AustralianPhoneNumber::make($this->faker->phoneNumber()),
            'abn' => $this->faker->numerify('###########'),
            'acn' => $this->faker->optional()->numerify('#########'),
        ];
    }

    public function ownedByBrokerGroup(?Group $group = null): self
    {
        return $this->state([
            'owning_broker_group_id' => $group?->id ?: Group::factory()->make(),
        ]);
    }

    public function company(): self
    {
        return $this->state([
            'kind_id' => Business::company(),
        ]);
    }

    public function partnership(): self
    {
        return $this->state([
            'kind_id' => Business::partnership(),
        ]);
    }

    public function trust(): self
    {
        return $this->state([
            'kind_id' => Business::trust(),
        ]);
    }

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
