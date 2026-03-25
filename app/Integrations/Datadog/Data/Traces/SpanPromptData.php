<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Laravel\Ai\Prompts\AgentPrompt;

final class SpanPromptData
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $template,
    ) {}

    public static function fromLaravelAgentPrompt(AgentPrompt $prompt): self
    {
        return new self(
            id: $prompt->agent::class,
            name: $prompt->agent::class,
            template: (string) $prompt->agent->instructions(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'template' => $this->template,
        ];
    }
}
