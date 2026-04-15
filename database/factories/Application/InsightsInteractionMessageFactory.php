<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteractionMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InsightsInteractionMessage>
 */
class InsightsInteractionMessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'content' => $this->faker->sentence(),
        ];
    }

    public function withContent(?string $content = null): self
    {
        return $this->state([
            'content' => $content ?: $this->faker->sentence(),
        ]);
    }

    public function forUser(): self
    {
        return $this->state([
            'role' => Role::User,
        ]);
    }

    public function forAssistant(): self
    {
        return $this->state([
            'role' => Role::Assistant,
        ]);
    }

    public function forSystem(): self
    {
        return $this->state([
            'role' => Role::System,
        ]);
    }
}
