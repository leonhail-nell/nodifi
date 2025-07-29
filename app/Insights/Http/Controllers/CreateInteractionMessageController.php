<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Actions\QueryKnowledgeBase;
use App\Insights\Data\Responses\InteractionData;
use App\Insights\Enums\Role;
use App\Insights\Http\Requests\CreateInteractionMessageRequest;
use App\Models\Application\InsightsInteraction;

final readonly class CreateInteractionMessageController
{
    public function __invoke(
        InsightsInteraction $interaction,
        CreateInteractionMessageRequest $request,
        QueryKnowledgeBase $queryKnowledgeBase,
    ): InteractionData {
        $userMessage = $interaction->messages()->create([
            'role' => Role::User,
            'content' => $request->input('content'),
        ]);

        $queryKnowledgeBase->__invoke($userMessage);

        return InteractionData::fromInteraction($interaction->refresh());
    }
}
