<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Insights\Enums\FeedbackRating;
use App\Models\Application\InsightsInteractionMessageFeedback;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InteractionMessageFeedbackData extends Data
{
    public function __construct(
        public string $interactionMessageId,
        public FeedbackRating $rating,
        public ?string $comment,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public ?CarbonInterface $createdAt,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public ?CarbonInterface $updatedAt,
    ) {}

    public static function fromInteractionMessageFeedback(InsightsInteractionMessageFeedback $feedback): self
    {
        return new self(
            interactionMessageId: $feedback->insights_interaction_message_id,
            rating: $feedback->rating,
            comment: $feedback->comment,
            createdAt: $feedback->created_at,
            updatedAt: $feedback->updated_at,
        );
    }
}
