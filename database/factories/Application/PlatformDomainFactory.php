<?php

namespace Database\Factories\Application;

use App\Enums;
use App\Models\Application\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlatformDomainFactory extends Factory
{
    public function definition(): array
    {
        return [
            'platform_id' => Platform::factory(),
            'domain' => $this->faker->safeEmailDomain(),
        ];
    }

    public function introducer()
    {
        return $this->state([
            'platform_id' => Enums\Platform::IntroducerPortal->id(),
        ]);
    }
}
