<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionPrompt;
use App\User;

final readonly class CreateInteraction
{
    public function __invoke(
        User $createdBy,
        Insight $insight,
        ?string $promptId = null,
        ?LlmModel $llmModel = null,
        ?KnowledgeBase $knowledgeBase = null,
    ): InsightsInteraction {
        $prompt = $promptId
            ? InsightsInteractionPrompt::insight($insight)->findOrFail($promptId)
            : InsightsInteractionPrompt::defaultForInsight($insight);

        return InsightsInteraction::create([
            'user_id' => $createdBy->id,
            'insights_interaction_prompt_id' => $prompt->id,
            'insight' => $insight,
            'llm_model' => $llmModel ?: LlmModel::default(),
            'knowledge_base' => $knowledgeBase ?: KnowledgeBase::default(),
        ]);
    }
}
