<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers\Console;

use App\Insights\Data\Responses\InteractionData;
use App\Models\Application\InsightsInteraction;

final readonly class GetConsoleInteractionMessageController
{
    public function __invoke(
        InsightsInteraction $interaction,
    ): InteractionData {
        return InteractionData::fromInteraction($interaction);
    }
}
