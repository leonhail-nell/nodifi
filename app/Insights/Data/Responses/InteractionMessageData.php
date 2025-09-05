<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteractionMessage;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InteractionMessageData extends Data
{
    public function __construct(
        public string $id,
        public Role $role,
        public string $content,
        public InteractionMessageMetadataData $metadata,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?CarbonImmutable $createdAt,
    ) {}

    public static function fromInteractionMessage(InsightsInteractionMessage $interactionMessage): self
    {
        return new self(
            id: $interactionMessage->id,
            role: $interactionMessage->role,
            content: $interactionMessage->content,
            metadata: InteractionMessageMetadataData::fromInteractionMessage($interactionMessage),
            createdAt: $interactionMessage->created_at,
        );
    }
}
