<?php

namespace Database\Factories\Webhooks;

use Illuminate\Database\Eloquent\Factories\Factory;

class WebhookSubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'url' => $this->faker->url(),
            'signing_key' => $this->faker->randomAscii(),
            'active' => true,
        ];
    }
}
