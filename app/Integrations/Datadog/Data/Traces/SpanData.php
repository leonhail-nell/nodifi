<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Throwable;

final class SpanData
{
    /**
     * @param  string[]|null  $tags
     */
    public function __construct(
        public readonly string $name,
        public readonly string $spanId,
        public readonly string $traceId,
        public readonly int $startNs,
        public readonly int $duration,
        public readonly SpanMetaData $meta,
        public readonly string $parentId = 'undefined',
        public readonly ?string $sessionId = null,
        public readonly ?string $service = null,
        public readonly string $status = 'ok',
        public readonly ?array $tags = null,
        public readonly ?SpanMetricsData $metrics = null,
    ) {}

    public static function fromLaravelAgent(
        AgentPrompt $prompt,
        AgentResponse $response,
        CarbonInterface $start,
        CarbonInterface $end,
    ): self {
        return new self(
            name: $prompt->agent::class,
            service: 'laravel',
            spanId: Str::uuid()->getHex()->toString(),
            traceId: self::traceId(),
            sessionId: $response->conversationId,
            startNs: (int) ($start->getPreciseTimestamp() * 1000),
            duration: (int) (($end->getPreciseTimestamp() - $start->getPreciseTimestamp()) * 1000),
            meta: SpanMetaData::fromLaravelAgent(
                prompt: $prompt,
                response: $response,
            ),
            metrics: SpanMetricsData::fromLaravelAgentResponse(
                response: $response
            ),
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
            name: $prompt->agent::class,
            service: 'laravel',
            status: 'error',
            spanId: Str::uuid()->getHex()->toString(),
            traceId: self::traceId(),
            startNs: (int) ($start->getPreciseTimestamp() * 1000),
            duration: (int) (($end->getPreciseTimestamp() - $start->getPreciseTimestamp()) * 1000),
            meta: SpanMetaData::fromLaravelAgentError(
                $prompt,
                $exception,
            ),
            tags: [
                'env:'.config('services.datadog.env'),
                'service:laravel',
                'source:php',
            ],
        );
    }

    public static function traceId(): string
    {
        if (! extension_loaded('ddtrace')) {
            return Str::uuid()->getHex()->toString();
        }

        return \DDTrace\logs_correlation_trace_id() ?: Str::uuid()->getHex()->toString(); // @phpstan-ignore-line
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'span_id' => $this->spanId,
            'trace_id' => $this->traceId,
            'parent_id' => $this->parentId,
            'start_ns' => $this->startNs,
            'duration' => $this->duration,
            'meta' => $this->meta->toArray(),
            'status' => $this->status,
            'tags' => $this->tags,
            'metrics' => $this->metrics?->toArray(),
            'service' => $this->service,
        ], fn ($value) => ! is_null($value));
    }
}
