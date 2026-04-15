<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceInputs;

use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Data\TraceInputData;
use App\Insights\Enums\LlmModel;
use App\Insights\Pipelines\KnowledgeBaseMessage;
use App\Insights\Pipelines\KnowledgeBaseRagContext;

class ConverseWithBedrockInputData extends TraceInputData
{
    public function __construct(
        public ?string $userQuery,
        /** @var KnowledgeBaseMessage[]|null */
        public ?array $conversationHistory,
        /** @var BedrockRetrieveResult[]|null */
        public ?array $retrievalResults,
        public ?LlmModel $llmModel,
        public ?float $temperature,
        public bool $stream,
        public ?string $systemPrompt = null,
        public ?string $taskPrompt = null,
    ) {}

    public static function fromKnowledgeBaseRagContext(KnowledgeBaseRagContext $context): self
    {
        return new self(
            userQuery: $context->userQuery,
            conversationHistory: $context->conversationHistory?->values()->toArray(),
            retrievalResults: $context->retrievalResults?->values()->all(),
            llmModel: $context->llmModel,
            temperature: $context->temperature,
            stream: $context->stream,
            systemPrompt: $context->systemPrompt,
            taskPrompt: $context->taskPrompt,
        );
    }
}
