<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Laravel\Ai\Responses\AgentResponse;

final class SpanMetricsData
{
    public function __construct(
        public readonly int $inputTokens,
        public readonly int $outputTokens,
        public readonly int $reasoningOutputTokens,
        public readonly int $cacheReadInputTokens,
        public readonly int $cacheWriteInputTokens,
        public readonly int $totalTokens,
    ) {}

    public static function fromLaravelAgentResponse(
        AgentResponse $response,
    ): self {
        return new self(
            inputTokens: $response->usage->promptTokens,
            outputTokens: $response->usage->completionTokens,
            reasoningOutputTokens: $response->usage->reasoningTokens,
            cacheReadInputTokens: $response->usage->cacheReadInputTokens,
            cacheWriteInputTokens: $response->usage->cacheWriteInputTokens,
            totalTokens: $response->usage->promptTokens +
                $response->usage->completionTokens +
                $response->usage->cacheReadInputTokens +
                $response->usage->cacheWriteInputTokens +
                $response->usage->reasoningTokens,
        );
    }

    public function toArray(): array
    {
        return [
            'input_tokens' => $this->inputTokens,
            'output_tokens' => $this->outputTokens,
            'reasoning_output_tokens' => $this->reasoningOutputTokens,
            'cache_read_input_tokens' => $this->cacheReadInputTokens,
            'cache_write_input_tokens' => $this->cacheWriteInputTokens,
            'total_tokens' => $this->totalTokens,
        ];
    }
}
