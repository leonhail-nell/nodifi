<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceOutputs;

use App\Insights\Data\TraceOutputData;
use Laravel\Ai\Responses\AgentResponse;

class LaravelAgentOutputData extends TraceOutputData
{
    public function __construct(
        public ?string $invocationId = null,
        public ?string $conversationId = null,
        public ?string $response = null,
        public ?int $promptTokens = null,
        public ?int $completionTokens = null,
        public ?int $reasoningTokens = null,
        public ?int $cacheWriteInputTokens = null,
        public ?int $cacheReadInputTokens = null,
    ) {}

    public static function fromAgentResponse(AgentResponse $response)
    {
        return new self(
            invocationId: $response->invocationId,
            conversationId: $response->conversationId ?? '',
            response: $response->text,
            promptTokens: $response->usage->promptTokens,
            completionTokens: $response->usage->completionTokens,
            reasoningTokens: $response->usage->reasoningTokens,
            cacheWriteInputTokens: $response->usage->cacheWriteInputTokens,
            cacheReadInputTokens: $response->usage->cacheReadInputTokens,
        );
    }
}
