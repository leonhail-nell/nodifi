<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InteractionData;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Http\Requests\CreateInteractionRequest;
use App\Models\Application\InsightsInteraction;

final readonly class CreateInteractionController
{
    public function __invoke(
        CreateInteractionRequest $request,
    ): InteractionData {
        return InteractionData::fromInteraction(
            InsightsInteraction::create([
                'user_id' => $request->authenticatedUser()->id,
                'llm_model' => $request->enum('llmModel', LlmModel::class) ?: LlmModel::default(),
                'knowledge_base' => $request->enum('knowledgeBase', KnowledgeBase::class) ?: KnowledgeBase::default(),
            ])
        );
    }
}
