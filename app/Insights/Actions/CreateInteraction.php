<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\User;

final readonly class CreateInteraction
{
    public function __invoke(
        User $createdBy,
        Insight $insight,
        ?string $title = null,
        ?LlmModel $llmModel = null,
        ?KnowledgeBase $knowledgeBase = null,
        ?string $systemRole = null,
        ?string $taskPrompt = null,
    ): InsightsInteraction {
        return InsightsInteraction::create([
            'user_id' => $createdBy->id,
            'insight' => $insight,
            'title' => is_string($title) ? substr($title, 0, 450) : null,
            'llm_model' => $llmModel ?: LlmModel::default(),
            'knowledge_base' => $knowledgeBase ?: KnowledgeBase::default(),
            'system_role' => $systemRole,
            'task_prompt' => $taskPrompt,
        ]);
    }
}
