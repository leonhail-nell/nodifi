<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceOutputs;

use App\Insights\Data\TraceOutputData;
use Laravel\Ai\Responses\AgentResponse;

class LaravelAgentOutputData extends TraceOutputData
{
    public function __construct(
        public string $invokationId,
        public string $conversationId,
        public string $response,
        public int $promptTokens,
        public int $completionTokens,
        public int $reasoningTokens,
        public int $cacheWriteInputTokens,
        public int $cacheReadInputTokens,
    ) {}

    public static function fromAgentResponse(AgentResponse $response)
    {
        return new self(
            invokationId: $response->invocationId,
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
