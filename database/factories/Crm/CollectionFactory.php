<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Models\Application\Group;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\User;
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

    public function ownedBy(?User $owner = null): self
    {
        return $this->state([
            'owning_user_id' => $owner?->id ?: User::factory()->create(),
        ]);
    }

    public function ownedByBrokerGroup(?Group $group = null): self
    {
        return $this->state([
            'owning_broker_group_id' => $group?->id ?: Group::factory()->create(),
        ]);
    }

    public function hasIndividual(?Individual $individual = null): self
    {
        return $this->afterCreating(fn (Collection $collection) => $collection->individualMembers()->save($individual ?: Individual::factory()
            ->ownedByBrokerGroup($collection->owningBrokerGroup)
            ->create()
        )
        );
    }

    public function archived(): self
    {
        return $this->state(['archived_at' => now()]);
    }

    protected function withFaker(): Generator
    {
        return \Faker\Factory::create('en_AU');
    }
}
