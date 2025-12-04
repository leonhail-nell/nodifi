<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceOutputs;

use App\Insights\Data\TraceOutputData;
use App\Insights\Pipelines\KnowledgeBaseRagContext;

class DecomposeQueryOutputData extends TraceOutputData
{
    public function __construct(
        /** @var string[]|null */
        public ?array $decomposedQueries,
        public int $inputTokens = 0,
        public int $outputTokens = 0,
    ) {}

    public static function fromKnowledgeBaseRagContext(KnowledgeBaseRagContext $context): self
    {
        return new self(
            decomposedQueries: $context->decomposedQueries,
            inputTokens: $context->decomposeQueryInputTokens,
            outputTokens: $context->decomposeQueryOutputTokens,
        );
    }
}
