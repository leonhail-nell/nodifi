<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Laravel\Ai\Responses\AgentResponse;

final class SpanOutputData
{
    /**
     * @param  \App\Integrations\Datadog\Data\Traces\SpanMessageData[]  $messages
     */
    public function __construct(
        public readonly array $messages,
    ) {}

    public static function fromLaravelAgentResponse(
        AgentResponse $response,
    ): self {
        return new self(
            messages: [
                SpanMessageData::fromAssistantPrompt(
                    prompt: $response->text,
                ),
            ],
        );
    }

    public function toArray(): array
    {
        return [
            'messages' => collect($this->messages)
                ->map(fn (SpanMessageData $message) => $message->toArray())
                ->all(),
        ];
    }
}
