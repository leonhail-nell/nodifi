<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InteractionPromptData;
use App\Insights\Enums\Insight;
use App\Insights\Http\Requests\GetInteractionPromptsRequest;
use App\Models\Application\InsightsInteractionPrompt;

final readonly class GetInteractionPromptsController
{
    public function __invoke(
        GetInteractionPromptsRequest $request,
    ) {
        /** @var Insight $insight */
        $insight = $request->enum('insight', Insight::class);

        return InsightsInteractionPrompt::insight($insight)
            ->orderByDesc('version')
            ->get()
            ->map(InteractionPromptData::fromInteractionPrompt(...))
            ->values();
    }
}
