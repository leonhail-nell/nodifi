<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceOutputs;

use App\Insights\Data\TraceOutputData;
use App\Insights\Pipelines\KnowledgeBaseRagContext;

class RetrieveQueriesOutputData extends TraceOutputData
{
    public function __construct(
        /** @var \App\Insights\Data\BedrockRetrieveResult[]|null */
        public ?array $retrievalResults,
    ) {}

    public static function fromKnowledgeBaseRagContext(KnowledgeBaseRagContext $context): self
    {
        return new self(
            retrievalResults: $context->retrievalResults?->values()->toArray(),
        );
    }
}
