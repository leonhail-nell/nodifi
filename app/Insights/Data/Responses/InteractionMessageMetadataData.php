<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Insights\Enums\FeedbackRating;
use App\Models\Application\InsightsInteractionMessage;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InteractionMessageMetadataData extends Data
{
    public function __construct(
        public ?FeedbackRating $rating,
    ) {}

    public static function fromInteractionMessage(InsightsInteractionMessage $interactionMessage): self
    {
        return new self(
            rating: $interactionMessage->feedback->rating ?? null,
        );
    }
}
