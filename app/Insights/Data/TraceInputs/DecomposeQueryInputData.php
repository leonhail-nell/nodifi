<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceInputs;

use App\Insights\Data\TraceInputData;
use App\Insights\Pipelines\KnowledgeBaseMessage;
use App\Insights\Pipelines\KnowledgeBaseRagContext;

class DecomposeQueryInputData extends TraceInputData
{
    public function __construct(
        public ?string $userQuery,
        /** @var KnowledgeBaseMessage[]|null */
        public ?array $conversationHistory,
    ) {}

    public static function fromKnowledgeBaseRagContext(KnowledgeBaseRagContext $context): self
    {
        return new self(
            userQuery: $context->userQuery,
            conversationHistory: $context->conversationHistory?->values()->toArray(),
        );
    }
}
