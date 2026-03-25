<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Carbon\CarbonInterface;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Throwable;

final class SendLlmSpansRequestData
{
    /**
     * @param  \App\Integrations\Datadog\Data\Traces\SpanData[]  $spans
     * @param  string[]|null  $tags
     */
    public function __construct(
        public readonly string $mlApp,
        public readonly array $spans,
        public readonly ?array $tags = null,
        public readonly ?string $sessionId = null,
    ) {}

    public static function fromLaravelAgent(
        AgentPrompt $prompt,
        AgentResponse $response,
        CarbonInterface $start,
        CarbonInterface $end,
    ): self {
        return new self(
            mlApp: config('services.datadog.llmobs_ml_app'),
            spans: [
                SpanData::fromLaravelAgent(
                    prompt: $prompt,
                    response: $response,
                    start: $start,
                    end: $end,
                ),
            ],
            tags: [
                'env:'.config('services.datadog.env'),
                'service:laravel',
                'source:php',
            ],
        );
    }

    public static function fromLaravelAgentError(
        AgentPrompt $prompt,
        Throwable $exception,
        CarbonInterface $start,
        CarbonInterface $end,
    ): self {
        return new self(
            mlApp: config('services.datadog.llmobs_ml_app'),
            spans: [
                SpanData::fromLaravelAgentError(
                    prompt: $prompt,
                    exception: $exception,
                    start: $start,
                    end: $end,
                ),
            ],
            tags: [
                'env:'.config('services.datadog.env'),
                'service:laravel',
                'source:php',
            ],
        );
    }

    public function toArray(): array
    {
        $attributes = array_filter([
            'ml_app' => $this->mlApp,
            'spans' => collect($this->spans)
                ->map(fn (SpanData $span) => $span->toArray())
                ->all(),
            'tags' => $this->tags,
            'session_id' => $this->sessionId,
        ], fn ($value) => ! is_null($value));

        return [
            'data' => [
                'type' => 'span',
                'attributes' => $attributes,
            ],
        ];
    }
}
