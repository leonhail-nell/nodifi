<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteractionPrompt;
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
            'insight' => Insight::KnowledgeBase,
            'llm_model' => LlmModel::default(),
            'knowledge_base' => KnowledgeBase::default(),
            'insights_interaction_prompt_id' => InsightsInteractionPrompt::factory()->create(),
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
