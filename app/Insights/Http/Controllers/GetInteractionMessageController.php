<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\Console\InteractionData;
use App\Models\Application\InsightsInteraction;

final readonly class GetInteractionMessageController
{
    public function __invoke(
        InsightsInteraction $interaction,
    ): InteractionData {
        return InteractionData::fromInteraction($interaction);
    }
}
