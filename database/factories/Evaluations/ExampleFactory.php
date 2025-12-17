<?php

declare(strict_types=1);

namespace Database\Factories\Evaluations;

use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExampleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'config' => [
                'applicationType' => ApplicationType::ConsumerAsset->value,
            ],
        ];
    }
}
