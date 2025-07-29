<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\InsightsInteraction>
 */
class InsightsInteractionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'llm_model' => LlmModel::default(),
            'knowledge_base' => KnowledgeBase::default(),
        ];
    }

    public function withUser(?User $user = null): self
    {
        return $this
            ->state([
                'user_id' => $user?->id ?: User::factory()->create(),
            ]);
    }
}
