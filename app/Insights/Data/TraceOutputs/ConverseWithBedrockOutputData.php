<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceOutputs;

use App\Insights\Data\TraceOutputData;
use App\Insights\Pipelines\KnowledgeBaseRagContext;

class ConverseWithBedrockOutputData extends TraceOutputData
{
    public function __construct(
        public ?string $content = null,
        public ?string $scratchpadContent = null,
        public ?int $inputTokens = 0,
        public ?int $outputTokens = 0,
        public ?string $llmInput = null,
    ) {}

    public static function fromKnowledgeBaseRagContext(KnowledgeBaseRagContext $context): self
    {
        return new self(
            content: $context->response,
            scratchpadContent: $context->scratchpadContent,
            inputTokens: $context->llmInputTokens,
            outputTokens: $context->llmOutputTokens,
            llmInput: $context->llmInput,
        );
    }
}
