<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses\Console;

use App\Data\Data;
use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Data\Responses\InteractionMessageMetadataData;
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
        /** @var BedrockRetrieveResult[]|null */
        public ?array $retrievalResults,
        public ?string $queryDecomposition,
        public ?string $scratchpadContent,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?CarbonImmutable $createdAt,
    ) {}

    public static function fromInteractionMessage(InsightsInteractionMessage $interactionMessage): self
    {
        return new self(
            id: $interactionMessage->id,
            role: $interactionMessage->role,
            content: $interactionMessage->content,
            retrievalResults: $interactionMessage->traceRuns()
                ->retrieval()
                ->first()
                ?->asRetrieveQueriesOutput()
                ->retrievalResults,
            queryDecomposition: implode(
                PHP_EOL,
                $interactionMessage->traceRuns()
                    ->queryDecomposition()
                    ->first()
                    ?->asDecomposeQueryOutput()
                    ->decomposedQueries ?? []
            ),
            metadata: InteractionMessageMetadataData::fromInteractionMessage($interactionMessage),
            scratchpadContent: $interactionMessage->traceRuns()
                ->llmGeneration()
                ->first()
                ?->asConverseWithBedrockOutput()
                ->scratchpadContent,
            createdAt: $interactionMessage->created_at,
        );
    }
}
