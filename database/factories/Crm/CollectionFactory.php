<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Models\Application\Group;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Crm\Collection>
 */
class CollectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'A Collection of Individuals',
            'summary' => $this->faker->text(),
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
