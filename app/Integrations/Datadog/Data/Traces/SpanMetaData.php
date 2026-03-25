<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use App\Integrations\Datadog\Enums\SpanKind;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Throwable;

final class SpanMetaData
{
    public function __construct(
        public readonly SpanKind $kind = SpanKind::Llm,
        public readonly ?SpanInputData $input = null,
        public readonly ?SpanOutputData $output = null,
        public readonly ?SpanCallMetadataData $metadata = null,
        public readonly ?SpanErrorData $error = null,
    ) {}

    public static function fromLaravelAgent(
        AgentPrompt $prompt,
        AgentResponse $response,
    ): self {
        return new self(
            input: SpanInputData::fromLaravelAgentPrompt($prompt),
            output: SpanOutputData::fromLaravelAgentResponse($response),
            metadata: SpanCallMetadataData::fromLaravelAgent($prompt, $response),
        );
    }

    public static function fromLaravelAgentError(
        AgentPrompt $prompt,
        Throwable $exception,
    ): self {
        return new self(
            input: SpanInputData::fromLaravelAgentPrompt($prompt),
            error: SpanErrorData::fromException($exception),
            metadata: SpanCallMetadataData::fromLaravelAgent($prompt),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'kind' => $this->kind->value,
            'input' => $this->input?->toArray(),
            'output' => $this->output?->toArray(),
            'metadata' => $this->metadata?->toArray() ?: null,
            'error' => $this->error?->toArray(),
        ], fn ($value) => ! is_null($value));
    }
}
