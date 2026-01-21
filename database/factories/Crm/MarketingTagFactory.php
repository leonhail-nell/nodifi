<?php

declare(strict_types=1);

namespace Database\Factories\Crm;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Crm\MarketingTag>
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
}
