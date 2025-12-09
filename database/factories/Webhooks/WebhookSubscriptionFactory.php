<?php

namespace Database\Factories\Webhooks;

use App\Webhooks\Enums\WebhookEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

class WebhookSubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'url' => $this->faker->url(),
            'signing_key' => $this->faker->word(),
            'active' => true,
            'events' => [
                fake()->randomElement(WebhookEvent::cases())->value,
            ],
        ];
    }
}
