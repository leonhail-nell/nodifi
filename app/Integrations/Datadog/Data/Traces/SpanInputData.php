<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Laravel\Ai\Prompts\AgentPrompt;

final class SpanInputData
{
    /**
     * @param  \App\Integrations\Datadog\Data\Traces\SpanMessageData[]  $messages
     */
    public function __construct(
        public readonly array $messages,
        public readonly ?SpanPromptData $prompt = null,
    ) {}

    public static function fromLaravelAgentPrompt(AgentPrompt $prompt): self
    {
        return new self(
            messages: [
                SpanMessageData::fromUserPrompt(
                    prompt: $prompt->prompt,
                ),
            ],
            prompt: SpanPromptData::fromLaravelAgentPrompt(
                prompt: $prompt,
            ),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'messages' => collect($this->messages)
                ->map(fn (SpanMessageData $message) => $message->toArray())
                ->all(),
            'prompt' => $this->prompt?->toArray(),
        ], fn ($value) => ! is_null($value));
    }
}
