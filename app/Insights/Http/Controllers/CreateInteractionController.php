<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Actions\CreateInteraction;
use App\Insights\Data\Responses\InteractionData;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Http\Requests\CreateInteractionRequest;
use App\Nodifi\BrokerBible\Enums\ApplicationType;

final readonly class CreateInteractionController
{
    public function __invoke(
        CreateInteractionRequest $request,
        CreateInteraction $createInteraction,
    ): InteractionData {
        /** @var Insight $insight */
        $insight = $request->enum('insight', Insight::class);

        return InteractionData::fromInteraction($createInteraction(
            createdBy: $request->authenticatedUser(),
            insight: $insight,
            llmModel: $request->enum('llmModel', LlmModel::class),
            knowledgeBase: $request->enum('knowledgeBase', KnowledgeBase::class),
            systemRole: $request->input('systemRole'),
            taskPrompt: $request->input('taskPrompt'),
            applicationTypes: $request->enums('applicationType', ApplicationType::class)
        ));
    }
}
