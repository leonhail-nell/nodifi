<?php

namespace Database\Factories\Application;

use App\Insights\Enums\Insight;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\InsightsInteractionPrompt>
 */
class InsightsInteractionPromptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'insight' => $this->faker->randomElement(Insight::cases()),
            'name' => $this->faker->sentence(3),
            'version' => 1,
            'prompt' => $this->faker->paragraphs(3, true),
        ];
    }

    public function version(int $version): self
    {
        return $this->state([
            'version' => $version,
        ]);
    }

    public function insight(Insight $insight): self
    {
        return $this->state([
            'insight' => $insight,
        ]);
    }
}
