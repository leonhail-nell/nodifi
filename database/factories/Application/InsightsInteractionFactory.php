<?php

declare(strict_types=1);

namespace Database\Factories\Application;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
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
        ];
    }

    public function withUser(?User $user = null): self
    {
        return $this
            ->state([
                'user_id' => $user?->id ?: User::factory()->create(),
            ]);
    }

    public function withUserMessage(?InsightsInteractionMessage $message = null, ?string $content = null): self
    {
        return $this
            ->afterCreating(function (InsightsInteraction $interaction) use ($content, $message) {
                $interaction->messages()->save(
                    $message ?: InsightsInteractionMessage::factory()
                        ->forUser()
                        ->withContent($content)
                        ->make()
                );
            });
    }

    public function withAssistantMessage(?InsightsInteractionMessage $message = null, ?string $content = null): self
    {
        return $this
            ->afterCreating(function (InsightsInteraction $interaction) use ($content, $message) {
                $interaction->messages()->save(
                    $message ?: InsightsInteractionMessage::factory()
                        ->forAssistant()
                        ->withContent($content)
                        ->make()
                );
            });
    }

    public function withSystemMessage(?InsightsInteractionMessage $message = null, ?string $content = null): self
    {
        return $this
            ->afterCreating(function (InsightsInteraction $interaction) use ($content, $message) {
                $interaction->messages()->save(
                    $message ?: InsightsInteractionMessage::factory()
                        ->forSystem()
                        ->withContent($content)
                        ->make()
                );
            });
    }
}
