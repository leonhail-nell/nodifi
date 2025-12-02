<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses\Console;

use App\Data\Data;
use App\Insights\Enums\FeedbackRating;
use App\Models\Application\InsightsInteractionMessage;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InteractionMessageMetadata extends Data
{
    public function __construct(
        public string $interactionId,
        public ?FeedbackRating $rating,
    ) {}

    public static function fromInteractionMessage(InsightsInteractionMessage $interactionMessage): self
    {
        return new self(
            interactionId: $interactionMessage->interaction_id,
            rating: $interactionMessage->feedback->rating ?? null,
        );
    }
}
