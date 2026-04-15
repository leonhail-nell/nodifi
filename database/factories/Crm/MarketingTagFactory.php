<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Models\Application\Group;
use App\Models\Crm\MarketingTag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MarketingTag>
 */
final class MarketingTagFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owning_broker_group_id' => Group::factory(),
            'name' => fake()->words(3, true),
        ];
    }

    public function ownedByBrokerGroup(?Group $group = null): self
    {
        return $this->state([
            'owning_broker_group_id' => $group?->id ?: Group::factory()->create(),
        ]);
    }
}
