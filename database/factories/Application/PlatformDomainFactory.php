<?php

namespace Database\Factories\Application;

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
}
